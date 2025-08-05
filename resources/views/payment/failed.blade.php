<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <style>
        body { 
            font-family: sans-serif; 
            text-align: center; 
            padding-top: 40px; 
            background: #f8f9fa;
        }
        .error { 
            color: red; 
            font-size: 18px; 
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <p class="error">❌ {{ $message }}</p>
    </div>
    <script>
        window.parent.postMessage('payment_failed', '*');
    </script>
</body>
</html>
