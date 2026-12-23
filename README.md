# URL SHORTNER

---

## Part1 -> point 1

[View the database diagram](https://dbdiagram.io/e/6b23dccc571207135aac104a/6b23e00f571207135aac39fd)

## Part1 -> point 2

- There was a suggestion to fuse the user data to the `links` table by adding `owner_name` and `owner_email`, but there were high probability of the columns to have a transitive dependency by changing the user data, which would result in performing multiple update operations, therefore having a potential data inconsistency caused by failing any of the update operations.
- The same issue was with combining `links` table columns with `link_clicks` as the `clicked_at` column would require constant updating resulting in data mismatch.
- Finally, the idea of combining `qr_codes` into `links` as any change in `links.short_code` and `links.status` would result into updating `qr_codes.object_key` and `qr_codes.status`.
