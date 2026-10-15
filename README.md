# Khayalgali Publishing Studio

PHP/MySQL journal prototype with a writer dashboard, public reading pages, categories, a daily thought and reader messages.

## Status

Local text publishing and public reading are verified using fictional content and a new empty schema. The demo login route is explicitly gated by `PORTFOLIO_DEMO=1`. This prototype needs CSRF protection, stronger upload validation, rate limiting and account/session hardening before a real deployment. Do not host the demo login on a public production service.

## Run locally

Set `DEMO_DB_PASSWORD` in your shell to a newly generated local value, then:

`docker compose -f compose.demo.yml up --build`

Open http://localhost:8080/demo.php to enter the local writer dashboard. The database starts empty. Publish a fictional story, then open `/` to read it. The regular login requires an admin row with a secure password hash; no admin account or password is committed.

`demo/schema.sql` defines an empty demonstration schema. No production records, reader messages, media uploads or private writings are included.

![Fictional published story](docs/published-story.jpg)

By [Lakshay Walia](https://lakshaywalia.com).
