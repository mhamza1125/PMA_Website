# Content to fill in before going live

Everything in `[SQUARE BRACKETS]` on the site is a placeholder. After editing, search the project for `[` followed by capital letters (or Urdu text in brackets) in `lang/` and `config/site.php` to check that nothing is left.

After changing text or pictures, commit, push and follow "Deploying an update" in [DEPLOYMENT.md](DEPLOYMENT.md).

## 1. Facts used all over the site

Fill in each one once in **`lang/en/book.php`** and once in **`lang/ur/book.php`**. They appear automatically in the headline, FAQ, page title, share preview, emails, slips and WhatsApp message.

| Placeholder | Urdu file | Example |
|---|---|---|
| `[BUSINESS NAME]` | `[کاروبار کا نام]` | Shop or publisher name shown beside the logo |
| `[BOOK TITLE]` | `[کتاب کا نام]` | |
| `[AUTHOR NAME]` | `[مصنف کا نام]` | |
| `[ACADEMY ADDRESS]` | `[اکیڈمی کا پتہ]` | Address shown in the footer |
| `[CALL TIME]` | `[کال کا وقت]` | 24 hours; shown on the thank-you page as "We will call you within …" |
| `[NUMBER OF PAGES]` | `[صفحات کی تعداد]` | 240 |
| `[BOOK LANGUAGE]` | `[کتاب کی زبان]` | Urdu |
| `[DELIVERY TIME]` | `[ڈیلیوری کا وقت]` | 3 to 5 working days |
| `[RETURN POLICY]` | `[واپسی کی پالیسی]` | One or two full sentences; shown as an FAQ answer |

## 2. Price, delivery charge and Meta Pixel

Set these in the admin panel at **/admin/settings**. Until then the site uses **sample values: Rs 1,500 for the book and Rs 200 for delivery**. The Pixel is off until an ID is entered.

| Value | Status |
|---|---|
| Book price | sample value, must be set |
| Delivery: free or a fixed amount | sample value, must be set |
| Meta Pixel ID | empty |

## 3. Phone numbers

In **`config/site.php`**:

| Placeholder | Setting |
|---|---|
| `[CONTACT PHONE]` | `phone` |
| `[WHATSAPP NUMBER]` | `whatsapp` |

Use any Pakistani format, such as `0300-1234567`. The call and WhatsApp buttons become links once a real number is there.

## 4. Topics: "What you will learn"

In **`lang/en/home.php`** and **`lang/ur/home.php`**, under `topics.items`. The nine titles are the ones given for the redesign; the page shows only the titles, to keep it short. Check them against the real table of contents. Topics can be added or removed; keep both languages the same.

## 5. Videos

1. In **`config/site.php`**, under `videos`, replace `null` with the YouTube ID: the part after `v=` in the address. Use 2 to 4 videos. Delete the lines you do not need.
2. In both **`lang/*/home.php`** files, under `videos.titles`, replace:
   - `[VIDEO 1 TITLE: What the book is about]`
   - `[VIDEO 2 TITLE: A look inside the book]`
   - `[VIDEO 3 TITLE: A sample repair]`

## 6. Pictures

All current pictures are drawn placeholders. Their originals are in **`resources/images`**. To replace one, put the new photo there under the same name (JPG, PNG or WebP, at least 900 pixels wide), then run:

```
php artisan site:images
```

This makes the small AVIF and WebP copies in `public/images` that the page uses. Commit both folders.

| File in `resources/images/` | What it should show |
|---|---|
| `book.png` | Front cover, flat and straight, 3 × 4. The page draws the 3D book around it |
| `gallery/cover.png` | Front cover |
| `gallery/contents.png` | List of chapters |
| `gallery/diagram.png` | A page with a diagram |
| `gallery/steps.png` | A page with repair steps |
| `gallery/tools.png` | A page about tools |
| `gallery/back.png` | Back cover |

Pictures can be added or removed in `config/site.php` under `gallery`, with captions in `lang/*/home.php` under `gallery.captions`. **Once real photos are in, set `sample_pictures` to `false`** in `config/site.php`; this removes the "Sample" labels.

Other files in `public/`:

| File | Size | What it is |
|---|---|---|
| `images/share-ur.jpg`, `images/share-en.jpg` | 1200 × 630 | Preview when the link is shared on WhatsApp or Facebook. Made from the page `/share-image?lang=ur` (and `?lang=en`), which only works on your own computer: open it at 1200 × 630 and save a screenshot after changing the cover or headline |
| `images/logo.svg` | square | Logo for the site, admin and slips |
| `favicon.svg`, `favicon.ico`, `apple-touch-icon.png` | 32 × 32 (ico), 180 × 180 (png) | Browser and phone icon |

`images/share.jpg` is the old preview picture and is no longer used. It can be deleted.

## 7. Statements to confirm

The draft copy makes these promises. Change the text if any of them is not true.

- The book starts from the basics and needs no experience.
- The chapters follow the order of a real repair.
- The methods suit most Android brands.
- Delivery is available everywhere in Pakistan.
- The delivery charge is per order, not per copy.
- Nothing is sent before a confirmation call, and no advance payment is ever asked for.
- Buyers can change or cancel until the book has been sent.

A fluent Urdu reader should proofread the files in `lang/ur/` before launch.
