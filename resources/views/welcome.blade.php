<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ad Builder</title>
    <style>
      body {
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        background: #f8fafc;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
      }
      .card {
        background: #ffffff;
        border-radius: 20px;
        padding: 32px;
        max-width: 560px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        text-align: center;
      }
      .card h1 {
        margin-bottom: 12px;
      }
      .card p {
        color: #475569;
      }
      .card a {
        display: inline-flex;
        margin-top: 20px;
        padding: 12px 20px;
        border-radius: 999px;
        background: #2563eb;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
      }
    </style>
  </head>
  <body>
    <div class="card">
      <h1>Ad Builder Platform</h1>
      <p>
        Create ads with image + text, export index.html and scripts.js, and track
        impressions and clicks.
      </p>
      <a href="{{ config('app.fe_url') }}">Getting started now</a>
    </div>
  </body>
</html>
