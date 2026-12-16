# Booking Rules

These are the proposed MVP rules for theatre ticket reservations. They describe the
intended application behavior; the UI library contains examples only and does not
enforce these rules.

## Customer booking

1. A customer must be signed in with an active account to make a reservation.
2. The selected performance must exist and start in the future.
3. A reservation must contain between 1 and 10 tickets.
4. A reservation cannot exceed the performance's remaining seat count.
5. The application reads the price from the database and calculates the total on the
   server. Never trust a price or total submitted by the browser.
6. For the MVP, a successful reservation is confirmed immediately. Online payment is
   not included in this rule set.
7. Seats are counted per performance; customers do not select individual seat numbers.
8. Each reservation receives one server-generated, unpredictable ticket code. Only
   the reservation owner and authorized administrators may view its details.

## Cancellation

1. A customer may cancel only their own reservation. An authorized administrator may
   cancel any reservation.
2. A reservation may be cancelled until its performance starts. Cancellation after
   the performance starts is rejected.
3. Cancellation changes the reservation status to `anuluar`; do not delete the
   reservation.
4. Return the reservation's ticket quantity to the performance's available seats
   exactly once. A reservation that is already cancelled must not return seats again.
5. Keep the reservation history for auditing.

## Application and database responsibilities

- Use the signed-in user's ID from the server-side session; do not accept a customer
  ID or administrator role from the request.
- Check that the signed-in account is active before booking. The booking procedure
  does not check the user's `aktiv` flag.
- Perform the availability check, reservation insert, and seat-count update
  transactionally so concurrent requests cannot oversell a performance.
- Verify the administrator's role in PHP before using the cancellation procedure's
  administrator bypass (`p_perdoruesi_id = 0`). Never let a request choose this value.
- Use the database price as the source of truth and retain the calculated total on the
  reservation.
- Use the database's current time for the future-performance and cancellation checks.

## Payment scope

The current schema has no payment status or payment record. For this MVP, reservations
are confirmed without online payment. Before adding payments, define payment states,
seat-hold expiration, failed-payment handling, and refund rules, then update this
document and the schema.

## Current database alignment

The rules correspond to the existing schema and procedures:

- `rezervimet.sasia` is constrained to 1–10 and reservation status is
  `konfirmuar` or `anuluar`.
- `sp_bli_bileta` checks that the performance is in the future, checks availability,
  calculates the total from the database price, and updates seats in a transaction.
- `sp_anulo_rezervimin` checks the owner, status, and performance time, then restores
  seats when cancellation succeeds.
- Reservation changes are recorded by the audit triggers.

See [`../database/01-skema.sql`](../database/01-skema.sql),
[`../database/02-procedurat.sql`](../database/02-procedurat.sql), and
[`../database/03-triggerat.sql`](../database/03-triggerat.sql).
