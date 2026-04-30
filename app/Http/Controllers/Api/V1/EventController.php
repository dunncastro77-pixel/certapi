<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class EventController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $events = Event::query()
            ->withCount(['participants', 'certificates'])
            ->search($request->string('search')->toString())
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return EventResource::collection($events);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = Event::query()->create($request->validated())
            ->loadCount(['participants', 'certificates']);

        return EventResource::make($event)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Event $event): EventResource
    {
        $event->load(['participants.certificate', 'certificates.participant'])
            ->loadCount(['participants', 'certificates']);

        return EventResource::make($event);
    }

    public function update(UpdateEventRequest $request, Event $event): EventResource
    {
        abort_if($event->hasGeneratedCertificates(), 423, 'This event is closed because certificates have already been generated.');

        $event->update($request->validated());
        $event->loadCount(['participants', 'certificates']);

        return EventResource::make($event);
    }

    public function destroy(Event $event): Response
    {
        abort_if($event->hasGeneratedCertificates(), 423, 'This event is closed because certificates have already been generated.');

        $event->delete();

        return response()->noContent();
    }
}
