## Mock Payment Mode

You can now simulate a successful payment without talking to Paymob. This is helpful while designing the user flow or when the gateway credentials are not ready yet.

### 1. Switch Modes

Set the environment variable (or change the value inside `config/payment.php`):

```
PAYMENT_MODE=mock   # live when you are ready for Paymob
```

Default is `mock`, so you can start testing immediately.

### 2. What Happens in Mock Mode?

- A new enrollment is created with `payment_status = completed`
- A transaction record is stored with `gateway = mock` and `status = success`
- The user is redirected straight to `payment_success.php`
- Frontend (courses, course player) treats the student as a paid user

### 3. How to Test

1. Log in with any student account
2. Open `checkout.php?course_id=YOUR_COURSE_SLUG`
3. Click “الدفع الآمن الآن”
4. You should see the success screen immediately with a mock transaction ID

### 4. Switching Back to Live Paymob

When real credentials are available:

```
PAYMENT_MODE=live
```

Ensure the Paymob keys/integration IDs in `config/payment.php` (or `.env`) are filled in, then the normal Paymob flow will run again.

### 5. Notes

- Mock mode only affects new checkout attempts; existing enrollments stay untouched.
- The admin panel will show the enrollment/payment method as `mock` so you can distinguish test data.
- No changes were made to Paymob callback files; once you switch back to `live`, everything works as before.


