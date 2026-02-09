<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $ad->headline }}</title>
    <style>
      .ad-container {
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 20px;
        max-width: 820px;
        margin: 0 auto;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e6e9f0;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        background: #ffffff;
      }
      .ad-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        cursor: pointer;
      }
      .ad-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 12px;
      }
      .ad-content h1 {
        font-size: 26px;
        margin: 0;
        color: #0f172a;
      }
      .ad-content p {
        margin: 0;
        color: #475569;
        line-height: 1.5;
      }
      .ad-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 999px;
        background: #2563eb;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        width: fit-content;
      }
      @media (max-width: 700px) {
        .ad-container {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>
    <div class="ad-container" data-ad-code="{{ $ad->code }}">
      <div class="ad-media">
        <img id="ad-image" src="{{ $ad->image_url }}" alt="{{ $ad->headline }}" />
      </div>
      <div class="ad-content">
        <h1>{{ $ad->headline }}</h1>
        <p>{{ $ad->body }}</p>
        <a
          class="ad-cta"
          href="{{ $ad->cta_url ?? '#' }}"
          target="_blank"
          rel="noopener noreferrer"
        >
          {{ $ad->cta_text ?? 'Learn more' }}
        </a>
      </div>
    </div>
    <script src="scripts.js"></script>
  </body>
</html>