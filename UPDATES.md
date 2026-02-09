### Change logs:

#### BE
- Added JWT auth flow with API guards, auth endpoints, and helper response wrapper.
- Added ads domain: models, migrations, repositories, services, API controllers/routes, and tracking job.
- Added public ad view endpoint and ad HTML/script rendering views.
- Added CORS handling for API + ad tracking, plus global TrackCors middleware.
- Switched queue/cache defaults to Redis and added `ad_trackers` queue config (Horizon/queue/.env.example).
- Updated welcome page and config (`fe_url`) for frontend entrypoint.
- Tweaked Nginx to serve static assets and pass query string to PHP.
- Added `MYSQL_INITDB_SKIP_TZINFO=1` to skip tzinfo import during MariaDB init on Windows.

#### FE
- Added app shell/navigation with auth-aware actions.
- Added routing, i18n setup, and localized strings.
- Added auth pages (login/register), profile page, and dashboard with preview/download actions.
- Added ad builder home page with preview, downloads, and local storage persistence.
- Added ad preview component with fullscreen and iframe rendering.
- Added API client, auth utilities, download helpers, and environment config.
- Updated frontend title and base styling.
