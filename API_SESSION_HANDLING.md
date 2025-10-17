# API Session Handling via Header

This document explains how to use the custom session handling mechanism implemented for the API endpoints.

## How It Works

1. When making API requests, clients must include an `X-Session-Id` header with their requests
2. If no `X-Session-Id` header is provided, the server creates a new session and returns the session ID in the response header
3. If an `X-Session-Id` header is provided, the server checks if that session exists in the database:
   - If it exists, the existing session is used
   - If it doesn't exist, a new session is created (the provided ID is discarded)
4. Session data is stored in the database using Laravel's built-in session system
5. Clients can also include an `X-Session-Locale` header to set the locale for the session

## Client Workflow

### First Request (No X-Session-Id)

For the first request, the client doesn't need to include the X-Session-Id header:

```bash
curl -X POST http://localhost/api/lang/set \
  -H "Content-Type: application/json" \
  -d '{"lang":"fr"}'
```

The server will:
1. Create a new session
2. Store the language in the session
3. Return the session ID in the X-Session-Id response header

Response:
```json
{
  "message": "Language set successfully",
  "lang": "fr"
}
```

With headers including:
```
X-Session-Id: abc123def456...
```

### Subsequent Requests

For subsequent requests, the client must include the received session ID in the X-Session-Id header:

```bash
curl -X GET http://localhost/api/lang/get \
  -H "X-Session-Id: abc123def456..."
```

Response:
```json
{
  "lang": "fr"
}
```

Setting a new language value with the same session:

```bash
curl -X POST http://localhost/api/lang/set \
  -H "Content-Type: application/json" \
  -H "X-Session-Id: abc123def456..." \
  -d '{"lang":"es"}'
```

Response:
```json
{
  "message": "Language set successfully",
  "lang": "es"
}
```

Verifying the updated value:

```bash
curl -X GET http://localhost/api/lang/get \
  -H "X-Session-Id: abc123def456..."
```

Response:
```json
{
  "lang": "es"
}
```

### Invalid Session ID

If an invalid session ID is provided, the server will create a new session:

```bash
curl -X POST http://localhost/api/lang/set \
  -H "Content-Type: application/json" \
  -H "X-Session-Id: invalid-session-id" \
  -d '{"lang":"de"}'
```

The server will:
1. Check if "invalid-session-id" exists in the database
2. Since it doesn't exist, create a new session
3. Return the new session ID in the X-Session-Id response header

## Locale Handling

The system also supports locale handling via the `X-Session-Locale` header:

### Setting Locale via Header

When making any request, include the `X-Session-Locale` header with a supported locale:

```bash
curl -X POST http://localhost/api/locale/set \
  -H "X-Session-Id: abc123def456..." \
  -H "X-Session-Locale: tr"
```

### Getting Current Locale

```bash
curl -X GET http://localhost/api/locale/get \
  -H "X-Session-Id: abc123def456..."
```

Response:
```json
{
  "locale": "tr"
}
```

### Supported Locales

The system supports these locales (defined in `config/languages.php`):
- `ru` (default from `config/app.locale`)
- `en`
- `tr`

If an unsupported locale is provided in the `X-Session-Locale` header, or if the header is missing and no locale is set in the session, the system will use the default locale from `config/app.locale`.

## Available Endpoints

### Language Management
- `POST /api/lang/set` - Set language in session
- `GET /api/lang/get` - Get language from session

### Locale Management
- `POST /api/locale/set` - Set locale via header (processed by middleware)
- `GET /api/locale/get` - Get current locale from session

## Implementation Details

- Middleware: `App\Http\Middleware\HeaderStartSession`
- Controller: `App\Http\Controllers\Api\SessionController`
- Routes: Defined in `routes/api.php` under `/lang` and `/locale` prefixes
- Session Driver: Database (configured in `.env` and `config/session.php`)

## Configuration

The session system uses the database driver by default:
- Table: `sessions` (default Laravel sessions table)
- Driver: `database` (set in `.env` file)
- Lifetime: 525600 minutes (1 year) for persistent sessions