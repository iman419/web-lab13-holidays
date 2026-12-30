![CI](https://github.com/iman419/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

# Public Holidays

**Live link:** https://web-lab13-holidays-production-d8d95cf2.up.railway.app

A small PHP app for IT 2001 Web Programming, Lab 13. Choose a country and a year to
see its public holidays and how many days are left until the next one.

The page calls `api/holidays.php`, and that endpoint calls the public
[Nager.Date](https://date.nager.at) API. No API key is needed.

## Endpoints

| Endpoint | Returns |
|---|---|
| `GET api/holidays.php?country=BA&year=2027` | the holidays and the next one |
| `GET api/health.php` | the status and the commit that is live |

## Run locally

```
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on pull requests.
- Railway builds the `Dockerfile` and deploys `main` only after CI is green (*Wait for CI*).
- `api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/iman419/web-lab13-holidays/actions/runs/52737327943
