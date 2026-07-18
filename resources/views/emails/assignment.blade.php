<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Project Assignment Notification</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: #fff; padding: 24px; border-radius: 8px; max-width: 560px; margin: auto; }
        .label { font-weight: bold; color: #555; }
    </style>
</head>
<body>
<div class="card">
    <h2 style="color:#1a1a2e;">Hi {{ $employee->name }},</h2>
    <p>You have been assigned to a new project on <strong>Mini CRM</strong>.</p>

    <table width="100%" cellpadding="8">
        <tr><td class="label">Project:</td><td>{{ $project->title }}</td></tr>
        <tr><td class="label">Start Date:</td><td>{{ $project->start_date->format('d M Y') }}</td></tr>
        <tr><td class="label">End Date:</td><td>{{ $project->end_date->format('d M Y') }}</td></tr>
        <tr><td class="label">Timeline:</td><td>{{ $project->timeline }} days</td></tr>
    </table>

    <hr>
    <p><strong>Your Login Credentials:</strong></p>
    <p>Email: <strong>{{ $employee->email }}</strong></p>
    <p>Password: <strong>{{ $plainPassword }}</strong></p>

    <p style="color:#888; font-size:12px; margin-top:16px;">
        Please log in and change your password after first login.
    </p>
</div>
</body>
</html>
