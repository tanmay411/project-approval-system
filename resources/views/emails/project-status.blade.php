<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Status — {{ config('app.name') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #334155; }
        .wrapper { max-width: 600px; margin: 40px auto; }
        .header  {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white; padding: 32px 40px; border-radius: 16px 16px 0 0; text-align: center;
        }
        .header h1  { font-size: 1.4rem; font-weight: 700; margin-top: 8px; }
        .header .logo { font-size: 1.1rem; opacity: .85; }
        .body   { background: #fff; padding: 40px; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; }
        .status-box {
            border-radius: 10px; padding: 16px 20px; margin: 24px 0; display: flex; align-items: center; gap: 12px;
        }
        .status-pending  { background: #fffbeb; border-left: 4px solid #fbbf24; }
        .status-approved { background: #ecfdf5; border-left: 4px solid #10b981; }
        .status-rejected { background: #fef2f2; border-left: 4px solid #ef4444; }
        .status-icon { font-size: 1.8rem; }
        .detail-row { display: flex; padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: .9rem; }
        .detail-label { width: 140px; color: #64748b; flex-shrink: 0; }
        .detail-value { font-weight: 600; color: #1e293b; }
        .btn-cta {
            display: inline-block; background: #4f46e5; color: white; padding: 12px 28px;
            border-radius: 8px; text-decoration: none; font-weight: 600; margin: 24px 0;
        }
        .footer { background: #f8fafc; padding: 24px 40px; text-align: center; border-radius: 0 0 16px 16px;
                  border: 1px solid #e2e8f0; border-top: none; font-size: .8rem; color: #94a3b8; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="logo">{{ config('app.name') }}</div>
        <h1>
            @if($event === 'submitted')   📋 Project Received
            @elseif($event === 'approved') 🎉 Project Approved!
            @else                          ❌ Project Update
            @endif
        </h1>
    </div>

    <div class="body">
        <p>Hello <strong>{{ $project->user->name }}</strong>,</p>

        <p style="margin-top:12px;line-height:1.7;">
            @if($event === 'submitted')
                We've received your project submission and it is now <strong>under review</strong>.
                Our team will evaluate it and get back to you as soon as possible.
            @elseif($event === 'approved')
                Great news! Your project has been <strong>approved</strong> by our admin team.
                You may proceed to the next steps.
            @else
                After careful review, your project has been <strong>rejected</strong>.
                Please see the reason below and feel free to revise and resubmit.
            @endif
        </p>

        {{-- Status Box --}}
        <div class="status-box status-{{ $event === 'submitted' ? 'pending' : $event }}">
            <div class="status-icon">
                @if($event === 'submitted')   ⏳
                @elseif($event === 'approved') ✅
                @else                          🚫
                @endif
            </div>
            <div>
                <strong style="text-transform:uppercase;font-size:.8rem;letter-spacing:.05em;">
                    Status: {{ $event === 'submitted' ? 'Pending Review' : ucfirst($event) }}
                </strong>
            </div>
        </div>

        {{-- Project Details --}}
        <div style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;margin-bottom:20px;">
            <div class="detail-row" style="padding:10px 16px;">
                <span class="detail-label">Project Name</span>
                <span class="detail-value">{{ $project->title }}</span>
            </div>
            <div class="detail-row" style="padding:10px 16px;">
                <span class="detail-label">Project ID</span>
                <span class="detail-value">#{{ $project->id }}</span>
            </div>
            <div class="detail-row" style="padding:10px 16px;">
                <span class="detail-label">Submitted</span>
                <span class="detail-value">{{ $project->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <div class="detail-row" style="padding:10px 16px;border-bottom:none;">
                <span class="detail-label">Last Updated</span>
                <span class="detail-value">{{ $project->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>

        {{-- Rejection reason --}}
        @if($event === 'rejected' && $project->rejection_reason)
        <div style="background:#fef2f2;border-radius:8px;padding:16px;margin-bottom:20px;">
            <strong style="color:#991b1b;display:block;margin-bottom:6px;">Rejection Reason:</strong>
            <p style="color:#7f1d1d;margin:0;font-size:.9rem;">{{ $project->rejection_reason }}</p>
        </div>
        @endif

        <a href="{{ url('/projects/' . $project->id) }}" class="btn-cta">View Project Details →</a>

        <p style="margin-top:20px;font-size:.85rem;color:#64748b;line-height:1.7;">
            If you have any questions, please contact our support team. This is an automated notification
            from the {{ config('app.name') }} system.
        </p>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        <p style="margin-top:4px;">This email was sent to {{ $project->user->email }}</p>
    </div>
</div>
</body>
</html>
