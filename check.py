"""Lecture seule de la boîte contact@maisyndic.lu : liste les e-mails reçus depuis une date (sans les marquer comme lus).
N'affiche jamais le mot de passe. Déclenché seulement si le fichier outbox/check-since existe (date au format 04-Dec-2026)."""
import email, imaplib, os, ssl, sys
from email.header import decode_header, make_header
PWD = os.environ.get("SMTP_PASSWORD", "")
if not os.path.exists("outbox/check-since"):
    sys.exit(0)
since = open("outbox/check-since").read().strip()
ctx = ssl.create_default_context()
imap = imaplib.IMAP4_SSL("ssl0.ovh.net", 993, ssl_context=ctx)
imap.login("contact@maisyndic.lu", PWD)
def h(v):
    try: return str(make_header(decode_header(v or "")))
    except Exception: return v or ""
typ, data = imap.list()
folders = []
for raw in data or []:
    line = raw.decode(errors="replace")
    name = line.rsplit(' "', 1)[-1].strip('"') if line.endswith('"') else line.split(" ")[-1]
    folders.append(name)
print("Dossiers :", folders)
for f in folders:
    if "Sent" in f or "Trash" in f or "Drafts" in f:
        continue
    typ, _ = imap.select(f'"{f}"', readonly=True)
    if typ != "OK":
        continue
    typ, ids = imap.search(None, "SINCE", since)
    for i in (ids[0].split() if ids and ids[0] else []):
        typ, msg = imap.fetch(i, "(BODY.PEEK[])")
        m = email.message_from_bytes(msg[0][1])
        body = ""
        for part in m.walk():
            if part.get_content_type() == "text/plain":
                try: body = part.get_payload(decode=True).decode(part.get_content_charset() or "utf-8", "replace")
                except Exception: pass
                break
        body = " ".join(body.split())
        if "anthropic" not in (m["From"] or "").lower():
            body = body[:1500]
        else:
            body = body[:6000]
        print(f"--- [{f}] {h(m['Date'])} | DE : {h(m['From'])} | OBJET : {h(m['Subject'])}")
        print("    ", body)
imap.logout()
