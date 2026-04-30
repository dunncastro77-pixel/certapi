<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParticipantRequest;
use App\Http\Resources\ParticipantResource;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ParticipantController extends Controller
{
    public function index(Request $request, Event $event): AnonymousResourceCollection
    {
        $participants = $event->participants()
            ->with('certificate')
            ->search($request->string('search')->toString())
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate($request->integer('per_page', 15));

        return ParticipantResource::collection($participants);
    }

    public function store(StoreParticipantRequest $request, Event $event): JsonResponse
    {
        abort_if($event->hasGeneratedCertificates(), 423, 'This event is closed because certificates have already been generated.');

        $participant = $event->participants()->create($request->validated())
            ->load('certificate');

        return ParticipantResource::make($participant)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Event $event, Participant $participant): ParticipantResource
    {
        abort_unless($participant->event_id === $event->id, 404);

        $participant->load('certificate');

        return ParticipantResource::make($participant);
    }

    public function destroy(Event $event, Participant $participant): Response
    {
        abort_unless($participant->event_id === $event->id, 404);
        abort_if($event->hasGeneratedCertificates(), 423, 'This event is closed because certificates have already been generated.');

        $participant->delete();

        return response()->noContent();
    }
}
