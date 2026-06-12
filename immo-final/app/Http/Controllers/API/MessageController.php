<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * GET /api/messages
     * Conversations groupées par interlocuteur (dernière message + non lus)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Récupérer tous les IDs des interlocuteurs distincts
        $partnerIds = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->select(DB::raw("
                CASE
                    WHEN sender_id = {$user->id} THEN receiver_id
                    ELSE sender_id
                END as partner_id
            "))
            ->distinct()
            ->pluck('partner_id');

        $conversations = [];

        foreach ($partnerIds as $partnerId) {
            $partner = User::find($partnerId);
            if (!$partner) continue;

            // Dernier message échangé
            $lastMessage = Message::where(function ($q) use ($user, $partnerId) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $partnerId);
                })
                ->orWhere(function ($q) use ($user, $partnerId) {
                    $q->where('sender_id', $partnerId)->where('receiver_id', $user->id);
                })
                ->latest()
                ->first();

            // Nombre de messages non lus (reçus par $user depuis $partner)
            $unreadCount = Message::where('sender_id', $partnerId)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count();

            $conversations[] = [
                'partner'        => [
                    'id'     => $partner->id,
                    'name'   => $partner->name,
                    'role'   => $partner->role,
                    'avatar' => $partner->avatar ? asset('storage/' . $partner->avatar) : null,
                ],
                'last_message'   => $lastMessage ? [
                    'id'         => $lastMessage->id,
                    'body'       => $lastMessage->body,
                    'is_read'    => $lastMessage->is_read,
                    'from_me'    => $lastMessage->sender_id === $user->id,
                    'created_at' => $lastMessage->created_at?->diffForHumans(),
                ] : null,
                'unread_count'   => $unreadCount,
                'property_id'    => $lastMessage?->property_id,
            ];
        }

        // Trier par date du dernier message (plus récent en premier)
        usort($conversations, function ($a, $b) {
            $dateA = $a['last_message']['created_at'] ?? null;
            $dateB = $b['last_message']['created_at'] ?? null;
            return $dateA <=> $dateB;
        });

        $conversations = array_reverse($conversations);

        return response()->json(['data' => $conversations]);
    }

    /**
     * GET /api/messages/{userId}
     * Fil de discussion avec un utilisateur + marquer messages comme lus
     */
    public function show(Request $request, int $userId)
    {
        $user    = $request->user();
        $partner = User::findOrFail($userId);

        // Marquer tous les messages reçus de ce partenaire comme lus
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = Message::where(function ($q) use ($user, $userId) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($user, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })
            ->with('property:id,title,city')
            ->orderBy('created_at')
            ->paginate(50);

        return response()->json([
            'partner'    => [
                'id'     => $partner->id,
                'name'   => $partner->name,
                'role'   => $partner->role,
                'phone'  => $partner->phone,
                'email'  => $partner->email,
                'avatar' => $partner->avatar ? asset('storage/' . $partner->avatar) : null,
            ],
            'data'       => $messages->map(fn($m) => $this->formatMessage($m, $user->id)),
            'pagination' => [
                'current_page' => $messages->currentPage(),
                'last_page'    => $messages->lastPage(),
                'total'        => $messages->total(),
            ],
        ]);
    }

    /**
     * POST /api/messages
     * Envoyer un message
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . $user->id,
            'body'        => 'required|string|max:2000',
            'property_id' => 'nullable|exists:properties,id',
        ]);

        try {
            $message = Message::create([
                'sender_id'   => $user->id,
                'receiver_id' => $validated['receiver_id'],
                'body'        => $validated['body'],
                'property_id' => $validated['property_id'] ?? null,
                'is_read'     => false,
            ]);

            $message->load('property:id,title,city');

            return response()->json([
                'message' => 'Message envoyé.',
                'data'    => $this->formatMessage($message, $user->id),
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * PUT /api/messages/{id}/read
     * Marquer un message spécifique comme lu
     */
    public function markRead(Request $request, int $id)
    {
        $user    = $request->user();
        $message = Message::findOrFail($id);

        if ($message->receiver_id !== $user->id) {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $message->update(['is_read' => true]);

        return response()->json(['message' => 'Message marqué comme lu.']);
    }

    private function formatMessage(Message $m, int $authUserId): array
    {
        return [
            'id'          => $m->id,
            'body'        => $m->body,
            'from_me'     => $m->sender_id === $authUserId,
            'sender_id'   => $m->sender_id,
            'receiver_id' => $m->receiver_id,
            'is_read'     => $m->is_read,
            'property'    => $m->property ? [
                'id'    => $m->property->id,
                'title' => $m->property->title,
                'city'  => $m->property->city,
            ] : null,
            'created_at'  => $m->created_at?->format('Y-m-d H:i'),
        ];
    }
}
