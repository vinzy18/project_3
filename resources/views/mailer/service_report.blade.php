<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
    }

    .container {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        background-color: #ffffff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .header {
        background-color: #007BFF;
        color: #ffffff;
        padding: 20px;
        text-align: center;
    }

    .content {
        padding: 20px;
    }

    .footer {
        background-color: #f1f1f1;
        color: #333333;
        text-align: center;
        padding: 10px;
        font-size: 14px;
    }

    .button {
        display: inline-block;
        padding: 10px 20px;
        margin-top: 20px;
        color: #ffffff;
        background-color: #007BFF;
        text-decoration: none;
        border-radius: 5px;
    }

    .ticket-details {
        margin-top: 20px;
        border-collapse: collapse;
        width: 100%;
    }

    .ticket-details th,
    .ticket-details td {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    .ticket-details th {
        background-color: #f2f2f2;
    }

    .note {
        background-color: #e2e3e5;
        padding: 15px;
        margin-top: 20px;
        border-radius: 5px;
    }

    .contact-info {
        margin-top: 20px;
        padding: 15px;
        background-color: #e9ecef;
        border-radius: 5px;
    }

    .contact-info h3 {
        margin-top: 0;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="" style="background-color: #007BFF; color: #ffffff; padding: 20px; text-align: center;">
            <h1>Helpdesk Service Report</h1>
        </div>
        <div class="content">
            <p>Please click the button below to confirm service report:</p>
            <a href="{{ $confirmationLink }}" class="button" style="margin-top:-5px;" target="_blank">Confirm
                Service
                Report</a>
        </div>
        <div class="footer">
            <p>&copy; 2024 Medika Plaza. All rights reserved.</p>
        </div>
    </div>
</body>

</html>