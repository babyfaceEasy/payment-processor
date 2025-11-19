#!/bin/bash
curl -X POST http://localhost:8080/api/v1/payments \
 -H "Content-Type: application/json" \
 -d '{
   "amount": 10.00,
   "currency": "USD",
   "customer": {"name":"Test User","email":"test@example.com","phone":"+1234567890"},
   "payment_method": {"card_number":"4242424242424242","exp_month":"12","exp_year":"2028","cvv":"123"}
 }'
