
## Challenge 1: Database Metadata Lock (Migration Freeze)
### Handle database migrations in high traffic


## The Problem

In a high-traffic Laravel application, running a database migration (`ALTER TABLE`) can freeze your entire website.

### Real World Scenario

Imagine you have 10,000 active users. You need to add a `bio` column to your `users` table. You run:

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('bio');
});

```


# Why This Happens

## The Cause: MySQL Metadata Lock

MySQL places a metadata lock on a table during `ALTER TABLE`.

## Step-by-Step Breakdown

| Step | What Happens |
|------|---------------|
| 1 | 100 users are reading their profiles (slow queries taking 20 seconds) |
| 2 | You run `php artisan migrate` to add a `bio` column |
| 3 | MySQL checks: "Is anyone using the `users` table?" |
| 4 | MySQL sees the 100 active queries → "I will wait for them" |
| 5 | While waiting, 1,000 new users try to log in |
| 6 | MySQL says: "I'm already waiting. You wait too." |
| 7 | All 1,100 queries are waiting → **SITE FROZEN** |
| 8 | After 20 seconds, original 100 queries finish |
| 9 | MySQL runs `ALTER TABLE` (takes 0.5 seconds) |
| 10 | Site unfreezes |

## Important Note

> ⚠️ **Only the table being migrated (`users`) is blocked.**  
> Other tables (`posts`, `comments`, `products`) continue working normally.

# How We Simulate This?
We build a controlled environment that reproduces the exact freeze.

## What We Need

| Component | Purpose                                                  |
|-----------|----------------------------------------------------------|
| Slow endpoint | Simulates users reading the `users` table for 20 seconds |
| k6 load test | Simulates 100 concurrent users hitting the slow endpoint |
| Migration | Attempts to add a column while traffic is running        |


### Wrong solution to see freeze
use wrong solution migration in `2026_06_07_142143_add_bio_to_users_table`

```bash
    Schema::table('users', function (Blueprint $table) {
            $table->string('bio')->nullable(false);

        });
```
## How to Reproduce

```bash
# Terminal 1: Start Laravel
docker-compose up -d --build

# Terminal 2: Start load test
k6 run k6-scripts/k6-load.js

# Terminal 3: Run migration (while load test is running)
php artisan migrate
```

##  What You Will See

- The migration command hangs and does not complete
- K6 requests timeout!
- The site appears completely frozen


## 4. The Correct Solution

Set a `lock_wait_timeout` so MySQL gives up after a few seconds instead of waiting forever.
use `ALGORITHM = INSTANT` Change the instruction manual only. Don't touch the data. (Takes 0.01 seconds)

use correct solution migration in `2026_06_07_142143_add_bio_to_users_table`

```bash 
       
        try {

           DB::statement("
              SET SESSION lock_wait_timeout = 2;
              ALTER TABLE users 
              ADD COLUMN bio TEXT DEFAULT '',
              ALGORITHM = INSTANT;
             
            ");
            
            echo "Migration completed successfully!\n";
        } catch (\Exception $e) {
            echo "Migration FAILED fast: " . $e->getMessage() . "\n";
            Log::error("Migration FAILED fast: " . $e->getMessage());
        }
```

| Component                         | Purpose                                                                                |
|-----------------------------------|----------------------------------------------------------------------------------------|
| SET SESSION lock_wait_timeout = 2 | Waits only 2 second for table locks before giving up (prevents long queue waits)       |
| ALGORITHM = INSTANT               | Changes only the table definition (metadata), not the data — completes in milliseconds |

<br>

## Non-Blocking Migrations

```bash 
We can use ALGORITHM = INSTANT or ALGORITHM = INPLACE.
ALGORITHM = COPY should be avoided as it blocks all reads/writes and requires double disk space.
We can set a lock_wait_timeout of 1-5 seconds.
This prevents the migration from freezing the table indefinitely.
Run schema migrations during off-peak hours even with INSTANT/INPLACE
```
<br>
<br>
