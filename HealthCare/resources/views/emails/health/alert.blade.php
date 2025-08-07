@component('mail::message')
# Health Alert Notification

Hello {{ $user->fullName() }},

We’ve detected that some of your recent health readings are **outside the normal range**, based on data from your monitoring device (**ID: {{ $user->adreno_no }}**).

Please take a moment to review the following:

---

## Abnormal Vital Signs

| Vital Sign         | Current Reading              | Normal Range          |
|--------------------|------------------------------|------------------------|
@if(isset($issues['spo2']))
| SpO₂ (%)           | {{ $sensorReading->Spo2 }}%              | 95–100%               |
@endif
@if(isset($issues['heart_rate']))
| Heart Rate (bpm)   | {{ $sensorReading->Heart_rate }} bpm     | 60–100 bpm            |
@endif
@if(isset($issues['temperature']))
| Temperature (°C)   | {{ $sensorReading->body_temperature }}°C | 36.1–37.5°C           |
@endif

---

## What This Could Mean

These readings might suggest:

@if(isset($issues['spo2']))
- Low oxygen levels (hypoxemia)  
@endif
@if(isset($issues['heart_rate']))
- Elevated heart rate (tachycardia)  
@endif
@if(isset($issues['temperature']))
- Fever or possible infection  
@endif

---

## What You Should Do

- Monitor how you are feeling and get some rest.
- If you feel unwell or experience symptoms like shortness of breath, chest pain, or a high fever, consider seeking medical attention.
- Contact your healthcare provider if you are concerned.

---

**Timestamp of reading:** {{ $timestamp }}  
**Device ID:** {{ $user->adreno_no }}

---

Thank you for using {{ config('app.name') }}. We're here to help you stay informed and healthy.

Best regards,  
**{{ config('app.name') }} Team**  
[{{ config('app.url') }}]({{ config('app.url') }})  
@endcomponent
