<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Update</title>
    <style>
        body { margin: 0; padding: 0; background: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif; color: #374151; }
        .wrapper { max-width: 600px; margin: 40px auto; }
        .header {
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%);
            padding: 32px 40px;
            border-radius: 16px 16px 0 0;
            text-align: center;
        }
        .header h1 { color: #fff; font-size: 24px; margin: 0 0 4px; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.7); margin: 0; font-size: 14px; }
        .body { background: #fff; padding: 40px; }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            margin: 16px 0;
        }
        .status-submitted { background: #dbeafe; color: #1e40af; }
        .status-approved  { background: #d1fae5; color: #065f46; }
        .status-rejected  { background: #fee2e2; color: #991b1b; }
        .project-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 24px 0;
        }
        .project-card h3 { margin: 0 0 8px; font-size: 16px; color: #1e1b4b; }
        .project-card p { margin: 0; color: #64748b; font-size: 14px; line-height: 1.6; }
        .reason-box {
            background: #fff7ed;
            border-left: 4px solid #f59e0b;
            border-radius: 0 8px 8px 0;
            padding: 16px;
            margin: 20px 0;
        }
        .reason-box h4 { margin: 0 0 8px; color: #92400e; font-size: 14px; }
        .reason-box p { margin: 0; color: #78350f; font-size: 14px; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            margin: 16px 0;
        }
        .meta { color: #94a3b8; font-size: 12px; margin-top: 8px; }
        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 40px;
            text-align: center;
            border-radius: 0 0 16px 16px;
            color: #94a3b8;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>
            @if($event === 'submitted') 📋 Project Submitted
            @elseif($event === 'approved') 🎉 Project Approved!
            @elseif($event === 'rejected') ❌ Project Rejected
            @endif
        </h1>
        <p>ProjectFlow — Project Management System</p>
    </div>

    <div class="body">
        <p style="font-size:16px">Hi <strong>{{ $userName }}</strong>,</p>

        @if($event === 'submitted')
        <p>Your project has been successfully submitted and is now <strong>pending review</strong> by our admin team. You'll be notified once a decision has been made.</p>
        <div style="text-align:center">
            <span class="status-badge status-submitted">⏳ Under Review</span>
        </div>

        @elseif($event === 'approved')
        <p>Congratulations! Your project has been <strong>approved</strong>. Great work!</p>
        <div style="text-align:center">
            <span class="status-badge status-approved">✅ Approved</span>
        </div>
        @if($adminName)
        <p class="meta" style="text-align:center">Reviewed by <strong>{{ $adminName }}</strong></p>
        @endif

        @elseif($event === 'rejected')
        <p>After review, your project submission has been <strong>rejected</strong>. Please see the reason below and feel free to make improvements and resubmit.</p>
        <div style="text-align:center">
            <span class="status-badge status-rejected">❌ Rejected</span>
        </div>
        @if($reason)
        <div class="reason-box">
            <h4>⚠️ Rejection Reason</h4>
            <p>{{ $reason }}</p>
        </div>
        @endif
        @if($adminName)
        <p class="meta">Reviewed by <strong>{{ $adminName }}</strong></p>
        @endif
        @endif

        <div class="project-card">
            <h3>📁 {{ $project->title }}</h3>
            <p>{{ Str::limit($project->description, 200) }}</p>
            @if($project->tags)
            <p style="margin-top:8px;font-size:12px;color:#94a3b8">Tags: {{ $project->tags }}</p>
            @endif
        </div>

        <p style="text-align:center">
            <a href="{{ url('/projects/' . $project->id) }}" class="btn">View Project Details →</a>
        </p>

        <p class="meta">Action timestamp: {{ $timestamp }}</p>

        <hr style="border:none;border-top:1px solid #e2e8f0;margin:24px 0">
        <p style="color:#94a3b8;font-size:13px">
            If you have questions, please contact your system administrator.
            This is an automated message — please do not reply directly to this email.
        </p>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} ProjectFlow. All rights reserved.</p>
        <p>You're receiving this because you have an account on ProjectFlow.</p>
    </div>
</div>
</body>
</html>
