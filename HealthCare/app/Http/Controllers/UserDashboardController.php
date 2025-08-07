<?php

namespace App\Http\Controllers;

use App\Mail\HealthAlertMail;
use App\Models\HealthAlert;
use App\Models\sensordata;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class UserDashboardController extends Controller
{
    public function dashboard(){
        return view('user.index');
    }
    public function findCare(){
        return view('user.findCare');
    }
    public function tests(){
        $users=User::all();
        return view('user.tests', compact('users'));
    }
    public function visits(){
        return view('user.visits');
    }



public function testInfo()
{
    $user = Auth::user();
    $sensordata = sensordata::where('adreno_no', $user->adreno_no)->get();

    foreach ($sensordata as $data) {
        $issues = [];
        $issueSummary = [];

        if ($data->Spo2 > 100) {
            $issues['spo2'] = true;
            $issueSummary[] = "SpO₂: {$data->Spo2}% (95–100%)";
        }
        if ($data->Heart_rate > 120) {
            $issues['heart_rate'] = true;
            $issueSummary[] = "HR: {$data->Heart_rate} bpm (60–100)";
        }
        if ($data->body_temperature > 38) {
            $issues['temperature'] = true;
            $issueSummary[] = "Temp: {$data->body_temperature}°C (36.1–37.5)";
        }

        if (!empty($issues)) {
            // Check if alert was sent within the last 20 minutes
            $recentAlert = HealthAlert::where('user_id', $user->id)
                ->where('sensor_id', $data->id)
                ->where('alerted_at', '>=', now()->subMinutes(20))
                ->exists();

            if (!$recentAlert) {
                // Send Email
                Mail::to($user->email)->send(new HealthAlertMail($user, $data, $issues, $data->created_at));

                // Prepare SMS content
                $summaryText = implode("; ", $issueSummary);
                $smsMessage = "Health Alert for {$user->name}: Abnormal readings detected - {$summaryText}. Time: {$data->created_at->format('M d, H:i')}.";

                try {
                    $AT = new \AfricasTalking\SDK\AfricasTalking(
                        env('AFRICASTALKING_USERNAME'),
                        env('AFRICASTALKING_API_KEY')
                    );

                    $sms = $AT->sms();
                    $sms->send([
                        'to' => $user->phone,
                        'message' => $smsMessage,
                    ]);
                } catch (\Exception $e) {
                    Log::error('SMS alert failed: ' . $e->getMessage());
                }

                // Save alert to DB
                HealthAlert::create([
                    'user_id' => $user->id,
                    'sensor_id' => $data->id,
                    'alerted_at' => now(),
                ]);
            }

            break; // stop after first critical issue
        }
    }

    return view('user.testInfo', compact('user', 'sensordata'));
}




public function myChart()
{
    $user = Auth::user();
    $sensordata = sensordata::where('adreno_no', $user->adreno_no)->get();

    foreach ($sensordata as $data) {
        $issues = [];
        $issueSummary = [];

        if ($data->Spo2 > 100) {
            $issues['spo2'] = true;
            $issueSummary[] = "SpO₂: {$data->Spo2}% (95–100%)";
        }
        if ($data->Heart_rate > 120) {
            $issues['heart_rate'] = true;
            $issueSummary[] = "Heart Rate: {$data->Heart_rate} bpm (60–100)";
        }
        if ($data->body_temperature > 38) {
            $issues['temperature'] = true;
            $issueSummary[] = "Temperature: {$data->body_temperature}°C (36.1–37.5°C)";
        }

        if (!empty($issues)) {
            // Check if alert was sent recently (last 20 minutes)
            $recentAlert = HealthAlert::where('user_id', $user->id)
                ->where('sensor_id', $data->id)
                ->where('alerted_at', '>', now()->subMinutes(20))
                ->first();

            if (!$recentAlert) {
                // Send email
                Mail::to($user->email)->send(new HealthAlertMail($user, $data, $issues, $data->created_at));

                // Send SMS
                try {
                    $AT = new \AfricasTalking\SDK\AfricasTalking(
                        env('AFRICASTALKING_USERNAME'),
                        env('AFRICASTALKING_API_KEY')
                    );

                    $sms = $AT->sms();
                    $sms->send([
                        'to' => $user->phone,
                        'message' => "Health Alert: Abnormal readings detected for {$user->name}:\n" . implode("\n", $issueSummary) . "\nTime: " . $data->created_at->format('M d, H:i'),
                    ]);
                } catch (\Exception $e) {
                    Log::error('SMS alert failed: ' . $e->getMessage());
                }

                // Record the alert
                HealthAlert::create([
                    'user_id' => $user->id,
                    'sensor_id' => $data->id,
                    'alerted_at' => now(),
                ]);
            }

            break; // Stop after first critical entry
        }
    }

    return view('user.myChart', compact('user', 'sensordata'));
}


}
