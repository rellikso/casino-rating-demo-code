#!/bin/bash

echo "Testing API session and locale handling via header..."

# Test 1: First request without session header (should create new session)
echo -e "\n1. First request without X-Session-Id header:"
response1=$(curl -s -X POST http://localhost:8000/api/lang/set \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"lang":"en"}' \
  -D - -o /dev/null)

echo "$response1"
session_id=$(echo "$response1" | grep "X-Session-Id" | cut -d' ' -f2 | tr -d '\r')
echo "Session ID: $session_id"

# Test 2: Get locale without X-Session-Locale header (should use default)
echo -e "\n2. Get locale without X-Session-Locale header (should use default):"
response2=$(curl -s -X GET http://localhost:8000/api/locale/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response2"

# Test 3: Set locale via header and get it back
echo -e "\n3. Set locale via X-Session-Locale header:"
response3=$(curl -s -X POST http://localhost:8000/api/locale/set \
  -H "X-Session-Id: $session_id" \
  -H "X-Session-Locale: tr" \
  -H "Accept: application/json" \
  -D - -o /dev/null)

echo "$response3"

# Test 4: Get locale after setting via header
echo -e "\n4. Get locale after setting via header:"
response4=$(curl -s -X GET http://localhost:8000/api/locale/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response4"

# Test 5: Set unsupported locale via header (should not change session)
echo -e "\n5. Set unsupported locale via X-Session-Locale header:"
response5=$(curl -s -X POST http://localhost:8000/api/locale/set \
  -H "X-Session-Id: $session_id" \
  -H "X-Session-Locale: unsupported" \
  -H "Accept: application/json" \
  -D - -o /dev/null)

echo "$response5"

# Test 6: Get locale after setting unsupported locale (should remain unchanged)
echo -e "\n6. Get locale after setting unsupported locale:"
response6=$(curl -s -X GET http://localhost:8000/api/locale/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response6"

# Test 7: New session with supported locale header
echo -e "\n7. New session with supported locale header:"
response7=$(curl -s -X POST http://localhost:8000/api/lang/set \
  -H "Content-Type: application/json" \
  -H "X-Session-Locale: en" \
  -H "Accept: application/json" \
  -d '{"lang":"de"}' \
  -D - -o /dev/null)

echo "$response7"
new_session_id=$(echo "$response7" | grep "X-Session-Id" | cut -d' ' -f2 | tr -d '\r')
echo "New Session ID: $new_session_id"

# Test 8: Get locale from new session
echo -e "\n8. Get locale from new session:"
response8=$(curl -s -X GET http://localhost:8000/api/locale/get \
  -H "X-Session-Id: $new_session_id" \
  -H "Accept: application/json")

echo "$response8"

echo -e "\nTesting completed."