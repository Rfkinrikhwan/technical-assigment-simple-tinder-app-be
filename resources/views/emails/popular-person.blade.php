<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popular Person Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            color: #FF6B6B;
            margin-bottom: 20px;
        }

        .content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .person-info {
            margin: 15px 0;
        }

        .person-info strong {
            color: #FF6B6B;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #888;
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            background-color: #FF6B6B;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🔥 Popular Person Alert!</h1>
        </div>

        <div class="content">
            <p>Hello Admin,</p>

            <p>We have a popular person on the platform!</p>

            <div class="person-info">
                <p><strong>Name:</strong> {{ $person->name }}</p>
                <p><strong>Age:</strong> {{ $person->age }}</p>
                <p><strong>Location:</strong> {{ $person->location }}</p>
                <p><strong>Total Likes Received:</strong> <span class="badge">{{ $likesCount }} likes</span></p>
            </div>

            <p>This person has received more than 50 likes! This might indicate high engagement and popularity on the
                platform.</p>

            <p><strong>Person ID:</strong> {{ $person->id }}</p>
        </div>

        <div class="footer">
            <p>This is an automated notification from Tinder App</p>
            <p>© {{ date('Y') }} Tinder App. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
