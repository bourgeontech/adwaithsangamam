<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use App\Models\CustomerDevice;
use App\Models\GroupMember;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class SendScheduledEventNotifications extends Command
{
    protected $signature = 'events:send-notifications';
    protected $description = 'Send scheduled notifications to families when event time is reached';

    public function handle()
    {
        Log::info('SendScheduledEventNotifications started at ' . now());

        $events = Event::where('scheduled_time', '<=', now())
            ->where('notification_sent', false)
            ->get();

        if ($events->isEmpty()) {
            Log::info('No events found to notify at this time.');
            return 0;
        }

        $factory = (new Factory)->withServiceAccount(storage_path('firebase/firebase-adminsdk.json'));
        $messaging = $factory->createMessaging();

        foreach ($events as $event) {
            Log::info("Processing event: {$event->id} - {$event->name}");

            if ($event->group_id) {
                $familyIds = GroupMember::where('group_id', $event->group_id)
                    ->where('type', 'family')
                    ->pluck('member_id')
                    ->toArray();
                
                $devices = CustomerDevice::whereIn('family_id', $familyIds)->get();
            } else {

                $devices = CustomerDevice::all();
            }

            if ($devices->isEmpty()) {
                Log::warning(" No customer devices found for event {$event->id}");
                continue;
            }

            foreach ($devices as $device) {
                try {
                    $message = CloudMessage::withTarget('token', $device->fcm_token)
                        ->withNotification(Notification::create(
                            "Event: {$event->name}",
                            $event->description ?? 'You have a new event scheduled.'
                        ))
                        ->withData([
                            'event_id' => (string) $event->id,
                            'title' => $event->name,
                            'description' => $event->description ?? 'You have a new event scheduled.'
                        ]);

                    $messaging->send($message);

                    Log::info(" Notification sent to family_id {$device->family_id} for event {$event->id}");

                } catch (\Exception $e) {
                    Log::error(" Failed to send notification to family_id {$device->family_id} for event {$event->id}: " . $e->getMessage());
                }
            }

            $event->notification_sent = true;
            $event->save();

            Log::info(" Event {$event->id} marked as notified.");
        }

        Log::info('SendScheduledEventNotifications finished at ' . now());
        return 0;
    }
}
