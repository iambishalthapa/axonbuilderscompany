<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>New Contact Submission</title>
  <style>
    /* Reset */
    body, p, h1, h2, h3, div, span {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background-color: #f4f4f7;
      color: #333;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      padding: 20px;
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
    }
    .email-wrapper {
      max-width: 600px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      border: 1px solid #e0e0e8;
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    /* Header */
    .email-header {
      background: linear-gradient(135deg, #0052cc, #0d6efd);
      color: #fff;
      padding: 24px 30px;
      font-size: 1.5rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
      user-select: none;
      letter-spacing: 0.02em;
    }
    /* Body */
    .email-body {
      padding: 30px 30px 40px;
      font-size: 1rem;
      color: #444;
    }
    .email-body p {
      margin-bottom: 20px;
      font-size: 1.1rem;
      color: #555;
    }
    .info-row {
      margin-bottom: 16px;
      font-weight: 600;
      color: #222;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.05rem;
    }
    .label {
      min-width: 80px;
      color: #0d6efd;
    }
    .message-box {
      margin-top: 25px;
      background: #f9faff;
      border-left: 5px solid #0d6efd;
      padding: 20px 25px;
      font-size: 1rem;
      color: #2c2c2c;
      border-radius: 0 8px 8px 0;
      white-space: pre-wrap;
      line-height: 1.5;
      box-shadow: inset 0 0 10px rgba(13, 110, 253, 0.1);
    }
    h2 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 15px;
      font-size: 1.3rem;
      user-select: none;
    }
    /* Footer */
    .email-footer {
      background: #f0f2f7;
      padding: 20px 30px;
      text-align: center;
      font-size: 0.9rem;
      color: #777;
      border-top: 1px solid #ddd;
      user-select: none;
    }
    /* Button style - if needed later */
    .btn {
      display: inline-block;
      margin-top: 25px;
      background: #0d6efd;
      color: #fff;
      text-decoration: none;
      padding: 12px 24px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 1rem;
      box-shadow: 0 4px 14px rgba(13,110,253,0.4);
      transition: background-color 0.25s ease;
    }
    .btn:hover {
      background: #084fc7;
      box-shadow: 0 6px 20px rgba(8,79,199,0.6);
    }

    /* Responsive */
    @media (max-width: 480px) {
      .email-wrapper {
        margin: 10px;
        width: auto !important;
        border-radius: 10px;
      }
      .email-header {
        font-size: 1.25rem;
        padding: 18px 20px;
      }
      .email-body {
        padding: 20px 20px 30px;
      }
      .info-row {
        font-size: 1rem;
        flex-wrap: wrap;
      }
      .label {
        min-width: 70px;
      }
      .message-box {
        padding: 15px 18px;
      }
      .email-footer {
        padding: 15px 20px;
        font-size: 0.85rem;
      }
      .btn {
        padding: 10px 20px;
        font-size: 0.9rem;
      }
    }

    /* Dark Mode Support */
    @media (prefers-color-scheme: dark) {
      body {
        background-color: #121217;
        color: #ddd;
      }
      .email-wrapper {
        background: #1e1e28;
        border-color: #33334d;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8);
        color: #ddd;
      }
      .email-header {
        background: linear-gradient(135deg, #0a3d99, #3b82f6);
        color: #e0e7ff;
        box-shadow: inset 0 -4px 10px rgba(0,0,0,0.5);
      }
      .email-body {
        color: #ccc;
      }
      .info-row {
        color: #bbb;
      }
      .label {
        color: #3b82f6;
      }
      .message-box {
        background: #2a2a3c;
        border-left-color: #3b82f6;
        color: #e0e7ff;
        box-shadow: inset 0 0 10px rgba(59,130,246,0.7);
      }
      h2 {
        color: #3b82f6;
      }
      .email-footer {
        background: #23232e;
        color: #777;
        border-top-color: #44445a;
      }
      .btn {
        background: #3b82f6;
        box-shadow: 0 4px 14px rgba(59,130,246,0.7);
        color: #fff;
      }
      .btn:hover {
        background: #2563eb;
        box-shadow: 0 6px 20px rgba(37,99,235,0.9);
      }
    }
  </style>
</head>
<body>
  <div class="email-wrapper" role="article" aria-label="New Contact Submission Email">
    <div class="email-header" aria-live="polite" aria-atomic="true">
      📩 New Contact Submission
    </div>

    <div class="email-body">
      <p>You’ve received a new message from your website contact form.</p>

      <div class="info-row"><span class="label">👤 Name:</span> {{ $contact->fullname }}</div>
      <div class="info-row"><span class="label">📧 Email:</span> {{ $contact->email }}</div>
      <div class="info-row"><span class="label">📞 Phone:</span> {{ $contact->phone }}</div>

      <h2>💬 Message:</h2>
      <div class="message-box" role="textbox" aria-label="Customer message">
        {{ $contact->message }}
      </div>

      <!-- Optional button if you want to add an action link -->
      <!-- <a href="mailto:{{ $contact->email }}" class="btn" target="_blank" rel="noopener">Reply to Customer</a> -->
    </div>

    <div class="email-footer">
      Thank You
    </div>
  </div>
</body>
</html>
