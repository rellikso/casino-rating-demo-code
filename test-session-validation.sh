#!/bin/bash

echo "Testing API session handling with session ID validation..."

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

# Test 2: Valid session ID (should use existing session)
echo -e "\n2. Request with valid session ID:"
response2=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response2"

# Test 3: Invalid session ID (should create new session)
echo -e "\n3. Request with invalid session ID:"
response3=$(curl -s -X POST http://localhost:8000/api/lang/set \
  -H "Content-Type: application/json" \
  -H "X-Session-Id: invalid-session-id" \
  -H "Accept: application/json" \
  -d '{"lang":"fr"}' \
  -D - -o /dev/null)

echo "$response3"
new_session_id=$(echo "$response3" | grep "X-Session-Id" | cut -d' ' -f2 | tr -d '\r')
echo "New Session ID: $new_session_id"

# Test 4: Verify new session is different
if [ "$session_id" != "$new_session_id" ]; then
    echo "✓ Different session IDs as expected"
else
    echo "✗ Session IDs should be different"
fi

# Test 5: Check that data is not shared between sessions
echo -e "\n4. Check that data is not shared between sessions:"
response5=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $new_session_id" \
  -H "Accept: application/json")

echo "$response5"

# Test 6: Use original session again to verify data persistence
echo -e "\n5. Use original session to verify data persistence:"
response6=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response6"

echo -e "\nTesting completed."