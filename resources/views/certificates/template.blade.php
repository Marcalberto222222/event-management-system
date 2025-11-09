<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 60px 40px;
            margin: 0;
        }
        h1 {
            font-size: 28px;
            color: #333;
            margin: 20px 0;
        }
        .name {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            border-bottom: 2px solid #000;
            display: inline-block;
            padding: 5px 30px;
        }
        .event {
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            color: #444;
        }
        p {
            font-size: 14px;
            margin: 10px 0;
            color: #666;
        }
        .signatures {
            margin-top: 50px;
        }
        .sig {
            display: inline-block;
            width: 200px;
            margin: 0 30px;
        }
        .sig-line {
            border-top: 1px solid #000;
            margin-bottom: 5px;
        }
        .small {
            font-size: 10px;
            color: #999;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <h1>CERTIFICATE OF PARTICIPATION</h1>
    
    <p>This certifies that</p>
    
    <div class="name">{{ $student->name }}</div>
    
    <p>has participated in</p>
    
    <div class="event">{{ $event->title }}</div>
    
    <p>{{ $event->organization->name }}</p>
    <p>{{ $event->event_date->format('F d, Y') }}</p>
    
    <div class="signatures">
        <div class="sig">
            <div class="sig-line"></div>
            <div>{{ $event->organizer->name }}</div>
            <small>Organizer</small>
        </div>
        <div class="sig">
            <div class="sig-line"></div>
            <div>EventHub</div>
            <small>Platform</small>
        </div>
    </div>
    
    <p class="small">Certificate ID: {{ $event->id }}-{{ $student->id }}-{{ $date->format('Ymd') }}</p>
</body>
</html>