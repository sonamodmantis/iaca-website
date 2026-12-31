# IACA website: install and run it on cPanel

This guide is for anyone who can log in to cPanel. You don't need to know any code.

The website runs on **PHP**, which every cPanel host already has. There is **no MySQL database to create**, and you don't need Node.js, Vercel or Supabase. The site keeps its content in one private database file that it creates by itself.

**Time needed:** about 20 minutes.

**You need:**

- Your cPanel login (for example `https://yourdomain.com:2083`)
- The file **`iaca-website-cpanel.zip`**
- A phone with an authenticator app (Google Authenticator, Microsoft Authenticator or 1Password, all free)

---

## 1. Check the PHP version (2 minutes)

1. In cPanel, search for **MultiPHP Manager** (on some hosts it's called **Select PHP Version**).
2. Tick your domain and choose **PHP 8.1** or newer (8.2 or 8.3 is ideal). Click **Apply**.
3. If your host has **Select PHP Version**, open **Extensions** and make sure these are ticked: `pdo_sqlite`, `sqlite3`, `mbstring`. They are usually on already.

You don't need to memorise this: the setup page in step 3 checks everything and tells you exactly what to fix.

## 2. Upload the website (5 minutes)

1. In cPanel, open **File Manager**.
2. Click **Settings** (top right), tick **Show Hidden Files (dotfiles)** and click **Save**. The website needs a hidden file called `.htaccess`.
3. Open the **`public_html`** folder. This is your website's main folder.
   - **If an old website is there** (for example WordPress), make a new folder called `old-site` and move the old files into it first, so nothing is lost.
   - **If the IACA site is for an addon domain or subdomain**, open that domain's folder instead. You can see the folder under cPanel **Domains**, in the "Document Root" column.
4. Click **Upload**, choose `iaca-website-cpanel.zip` and wait for 100%. Go back to File Manager.
5. Right-click the zip file and choose **Extract**, then click **Extract Files**. If it asks about overwriting `.htaccess`, say yes.
6. Delete the zip file (right-click > **Delete**).

You should now see `index.php`, `.htaccess`, and the folders `app`, `assets` and `uploads` inside `public_html`.

## 3. Create your admin account (3 minutes)

Do this straight after uploading, so nobody else can claim the setup page first.

1. Open **`https://yourdomain.com/setup`** in your browser.
2. Every line should show a green ✓. If one shows ✗, follow the instruction next to it and reload the page.
3. Enter your email and a password of at least 12 characters. Click **Create my admin account**.
4. Set up two-step verification:
   - Click **Set up authenticator app**.
   - In the app on your phone, tap **+** and scan the QR code.
   - Type the 6-digit code from the app and click **Turn on**.

That's it. The setup page now locks itself and can't be used again.

> **Where is the database?** The site created a private folder called **`iaca-data`** next to `public_html` (in your cPanel home folder). It holds the database. Never delete it. If your host doesn't allow that folder, the site uses `public_html/app/data` instead, which is locked so visitors can't open it.

## 4. Turn on the padlock (SSL) and connect your domain

**If your domain already points to this hosting** (your old site opened from here), skip to "SSL".

**Point the domain:** at the company where you bought the domain (GoDaddy, Namecheap and so on), set the **nameservers** to the ones your hosting company gave you in their welcome email. Changes can take a few hours to work everywhere.

**SSL (free padlock):**

1. In cPanel, open **SSL/TLS Status**.
2. Tick your domain (and `www.` version) and click **Run AutoSSL**. Wait a few minutes until the padlocks turn green.
3. Open cPanel **Domains**, find your domain and switch **Force HTTPS Redirect** on. Now everyone always gets the secure version.

## 5. Fill in your settings (3 minutes)

Sign in at **`https://yourdomain.com/admin`** and open **Settings**.

- **Website address:** type your full address, for example `https://internationalartcustody.org`. It is used in emails, the sitemap and the RSS feed.
- **Public contact email, telephone and LinkedIn:** shown on the Contact page and in the footer. Leave telephone or LinkedIn empty to hide them.
- **Time zone:** for example `Asia/Kolkata` or `Europe/London`. News publish times use this.
- **Email notifications:** put your email here to be told about new contact messages and DAP applications. Tick **Send a test email when I save** to check email works.

Click **Save settings**.

### If emails don't arrive

The website sends email from your hosting's mail server as `no-reply@yourdomain.com`.

1. Check your spam folder first.
2. In cPanel, open **Email Deliverability**. If your domain shows a problem, click **Repair** for SPF and DKIM. This helps Gmail and Outlook trust your emails.

Email is only needed for notifications and "Forgot password". Everything else works without it. When you invite another admin, the invitation link is also shown on screen so you can send it yourself.

## 6. Adding and updating content

Everything is done in the admin panel at `/admin`. Changes appear on the website immediately.

| Menu | What it's for |
| --- | --- |
| **Publications** | Add a document (code like `CGN-003`, version `1.0`, PDF). Use **New version** to publish a revision: the old version is marked *Superseded* automatically and the Revision Log updates itself. |
| **News** | News, notices and releases. Set a future **Publish at** time to schedule one. |
| **Key dates** | Releases, consultation windows, meetings and deadlines. Past dates move to "Past" automatically. |
| **Advisory members** | People on the Advisory Structure page, each with a profile page and optional photo. |
| **Reference Index** | Issue a CDRI number (`IACA-CDRI-2026-0001`, `-0002` …) for a custody event. To add many at once, click **Import from a file**: you see a preview before anything is saved. |
| **DAP applications** | Applications from the website. Set **Aligned** to issue a 12-month Alignment Statement that anyone can check on the DAP page. |
| **Messages** | Contact form messages. Reply by email, then **Mark handled**. |
| **Pages** | Add your own pages (see below). |
| **Admins** | Invite or remove other admins. |
| **Settings** | Contact details, Google Analytics, search engines, security and backups. |

**Formatting text** in news, profiles and pages:

```
Leave a blank line between paragraphs.

## A heading
### A smaller heading

- A bullet point
- Another bullet point

**bold words**
[link text](https://example.org)    or    [Contact us](/contact)
```

## 7. Adding a new page

1. In the admin panel, open **Pages**.
2. Fill in the **Page title**. The **Web address** is made from the title automatically (for example "Frequently asked questions" becomes `/frequently-asked-questions`). You can type a shorter one, like `faq`.
3. Add an **Introduction** (shown large under the title) and the **Page content**, using the formatting above.
4. Fill in **Search engine description**: one or two sentences shown in Google results.
5. Keep **List in the footer** ticked if you want a link to it in the footer. **Order in footer** decides the order (smaller numbers first).
6. Click **Save page**, then **View page** to see it.

To link to the new page from a news item or another page, write `[FAQ](/faq)`.

The built-in pages (Home, About, Custody Framework, and so on) have fixed wording. To change their text, ask a developer, or edit the matching file in `public_html/app/views/pages/` with File Manager's **Edit** button (the text sits between the HTML tags; change only the words).

## 8. Basic SEO (getting found on Google)

The site already does the technical parts for you:

- Every page has its own title and description, and a "canonical" address so Google doesn't see duplicates.
- A **sitemap** lists every page automatically at `/sitemap.xml`, including new publications, news and pages.
- `/robots.txt` tells search engines to skip the admin area.
- Old WordPress addresses (`/privacy-policy-2/`, `/custody-documentation-reference-index/`) redirect to the new pages.
- Pages load fast: no external fonts or trackers unless you turn on Google Analytics.

**What you should do once:**

1. Go to **Google Search Console** (search for it) and click **Add property**. Choose **Domain** and type your domain.
2. Google shows a TXT record. In cPanel, open **Zone Editor**, click **+ Add Record** next to your domain, choose **TXT**, paste the value and save. Back in Search Console, click **Verify** (it can take up to an hour).
   - Alternative: choose **URL prefix** and the **HTML tag** method, then paste the tag into **Settings > Google Search Console verification code** in the admin panel.
3. In Search Console, open **Sitemaps**, type `sitemap.xml` and click **Submit**.

**Good habits:**

- Give every publication a clear **Summary**, and every news item a **Short summary**. These become the Google description.
- Use plain, descriptive titles ("Transfer Protocol Reference", not "Document 2").
- In Settings, keep the **Default description** up to date.

## 9. Google Analytics (visitor statistics)

1. Go to **analytics.google.com** and sign in with a Google account.
2. Click **Start measuring** (or **Admin > Create > Property**). Name it "IACA website", choose your time zone and currency, and continue.
3. Choose **Web** as the platform. Enter your website address and a name, then click **Create stream**.
4. Copy the **Measurement ID**. It looks like `G-XXXXXXXXXX`.
5. In the IACA admin panel, open **Settings**, paste it into **Google Analytics measurement ID** and click **Save settings**.

Visits start to appear in Google Analytics within a few minutes (open **Reports > Realtime** and visit your site to check). The Privacy Policy adds a paragraph about analytics automatically. To turn analytics off, empty the box and save.

## 10. More admins, lost passwords and lost phones

- **Add an admin:** **Admins > Invite an admin**. They get a link (by email, and shown on screen for you to forward) to choose their own password. The link works once, for 7 days.
- **Remove an admin:** **Admins > Remove**.
- **Forgot password:** click **Forgot password?** on the sign-in page. A reset link is emailed (works for 1 hour).
- **Locked out completely** (lost phone, or email doesn't work):
  1. In File Manager, open the **`iaca-data`** folder (in your home folder, next to `public_html`). If it doesn't exist, open `public_html/app/data`.
  2. Click **+ File** and create an empty file named exactly **`reset-admin`**.
  3. Open `https://yourdomain.com/setup`. Enter your admin email and a new password. Your authenticator is removed, so set it up again afterwards.
  4. The `reset-admin` file is deleted automatically.

## 11. Backups

- **Content:** in the admin panel, **Settings > Download database backup** gives you one file with all content, applications, messages and settings. Do this every month and keep it somewhere safe (for example Google Drive).
- **Everything:** in cPanel, **Backup > Download a Home Directory Backup** includes the database (`iaca-data`), uploaded PDFs and photos (`public_html/uploads`) and the website files. Many hosts also make automatic backups.

**To restore the database:** in File Manager, open `iaca-data`, upload your backup file, delete the old `iaca-….sqlite` file and rename the backup to the old file's exact name.

## 12. Updating the website later

When you receive a new version of `iaca-website-cpanel.zip`:

1. Download a backup first (section 11).
2. Upload the zip to `public_html` and **Extract** it, overwriting the existing files.

Your content, uploads and settings are not touched, because they live in `iaca-data` and `uploads`.

### Optional: updates from GitHub with cPanel Git Version Control

If your developer keeps the site on GitHub, cPanel can pull updates for you instead of uploading zips.

1. In cPanel, open **Git™ Version Control** and click **Create**.
2. Paste the repository's clone URL. For a private repository, your developer first adds your cPanel SSH key to GitHub as a "deploy key" (cPanel > **SSH Access** shows the key).
3. Set **Repository Path** to something like `repositories/iaca-website` (not inside `public_html`) and click **Create**.
4. To update: open **Manage > Pull or Deploy**, click **Update from Remote**, then **Deploy HEAD Commit**. The included `.cpanel.yml` file copies the website into `public_html` and never touches your content.

If the site is on an addon domain, ask your developer to change `DEPLOYPATH` in `.cpanel.yml` to that domain's folder.

## 13. If something goes wrong

| Problem | Fix |
| --- | --- |
| **"500 Internal Server Error"** | Check the PHP version is 8.1+ (step 1). If it still happens, open `.htaccess` in File Manager and delete the line `Options -Indexes`, then save. |
| **Home page works but other pages show "Not Found"** | The hidden `.htaccess` file is missing. Turn on **Show Hidden Files** (step 2) and extract the zip again. |
| **PDF upload says the file is too large** | cPanel > **MultiPHP INI Editor** > choose your domain > set `upload_max_filesize` to `32M` and `post_max_size` to `34M` > **Apply**. |
| **Setup says the data folder can't be created** | In File Manager, right-click `public_html/app/data` > **Change Permissions** > `755`. |
| **Emails don't arrive** | See "If emails don't arrive" in section 5. |
| **You see the old website** | Your browser or the domain DNS is still updating. Wait an hour and try a private/incognito window. |

## Security, in short

- Admin sign-in needs your password **and** a code from your phone. You can't turn this requirement off by accident: it's a setting in **Settings > Security**, which itself needs the code.
- After 10 sign-in attempts in 15 minutes, sign-in pauses for 15 minutes for that connection.
- Contact and DAP forms block spam bots automatically and limit repeat submissions.
- The database and code folders can't be opened from the web. Uploaded files can't run as programs.
- Everyone is signed out automatically after 8 hours without activity, and everywhere at once when a password changes.
