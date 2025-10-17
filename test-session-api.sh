#!/bin/bash

echo "Testing API session handling via header..."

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

# Test 2: Second request with the same session ID
echo -e "\n2. Second request with X-Session-Id header:"
response2=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response2"

# Test 3: Set a different language with the same session ID
echo -e "\n3. Setting different language with same session ID:"
response3=$(curl -s -X POST http://localhost:8000/api/lang/set \
  -H "X-Session-Id: $session_id" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"lang":"fr"}' \
  -D - -o /dev/null)

echo "$response3"

# Test 4: Retrieve the updated language
echo -e "\n4. Retrieving updated language:"
response4=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $session_id" \
  -H "Accept: application/json")

echo "$response4"

# Test 5: New session without header
echo -e "\n5. New session without X-Session-Id header:"
response5=$(curl -s -X POST http://localhost:8000/api/lang/set \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"lang":"de"}' \
  -D - -o /dev/null)

echo "$response5"
new_session_id=$(echo "$response5" | grep "X-Session-Id" | cut -d' ' -f2 | tr -d '\r')
echo "New Session ID: $new_session_id"

# Test 6: Retrieve language from new session
echo -e "\n6. Retrieving language from new session:"
response6=$(curl -s -X GET http://localhost:8000/api/lang/get \
  -H "X-Session-Id: $new_session_id" \
  -H "Accept: application/json")

echo "$response6"