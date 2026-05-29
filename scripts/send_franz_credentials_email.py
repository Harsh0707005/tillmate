#!/usr/bin/env python3
"""
Send Tillmate credentials email for Franz Weathers (applekingsja).
Run on your machine — server SMTP to Gmail is often blocked.

Examples:
  python3 send_franz_credentials_email.py --password 'ke9Jnd7hG6F1Tm1!'
  python3 send_franz_credentials_email.py --generate-password
  python3 send_franz_credentials_email.py --preview
"""

from __future__ import annotations

import argparse
import secrets
import smtplib
import ssl
import string
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText
from pathlib import Path

SMTP_HOST = "smtp.gmail.com"
SMTP_PORT = 587
SMTP_USER = "harshmodi7705@gmail.com"
SMTP_PASSWORD = "ictvpkcavhblmzkp"
SMTP_FROM_EMAIL = "harshmodi7705@gmail.com"
SMTP_FROM_NAME = "Tillmate"
SMTP_USE_TLS = True

USER_NAME = "Franz Weathers"
USER_EMAIL = "franzweathers@gmail.com"
USER_PHONE = "8765926971"
LOGIN_URL = "https://applekingsja.usetillmate.com/login"

DEFAULT_RECIPIENTS = [
    USER_EMAIL
]

SUBJECT = "Tillmate: Your account credentials"
PREVIEW_PATH = Path(__file__).resolve().parent / "franz_credentials_email_preview.html"


def generate_password(length: int = 12) -> str:
    alphabet = string.ascii_letters + string.digits
    core = "".join(secrets.choice(alphabet) for _ in range(length))
    return core + "Tm1!"


def build_html(name: str, email: str, password: str, phone: str, login_url: str) -> str:
    phone_row = ""
    if phone:
        phone_row = f"""
      <tr>
        <td style="padding: 8px 0; font-size: 13px; color: #666;">Phone</td>
        <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{phone}</td>
      </tr>"""

    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Tillmate Account</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f5f5; color: #333;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f5f5f5;">
    <tr>
      <td align="center" style="padding: 40px 20px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e8e8e8; border-radius: 8px;">
          <tr>
            <td style="padding: 40px 36px;">
              <p style="margin: 0 0 20px 0; font-size: 15px;">Hello {name},</p>
              <p style="margin: 0 0 24px 0; font-size: 15px; line-height: 1.6; color: #444;">An account has been created for you. Use the details below to sign in.</p>
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #fafafa; border: 1px solid #eee; border-radius: 6px;">
                <tr>
                  <td style="padding: 20px 24px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                      <tr>
                        <td style="padding: 8px 0; font-size: 13px; color: #666;">Username</td>
                        <td style="padding: 8px 0; font-size: 14px; font-weight: 500;">{name}</td>
                      </tr>
                      <tr>
                        <td style="padding: 8px 0; font-size: 13px; color: #666;">Email</td>
                        <td style="padding: 8px 0; font-size: 14px; font-weight: 500;">{email}</td>
                      </tr>
                      <tr>
                        <td style="padding: 8px 0; font-size: 13px; color: #666;">Password</td>
                        <td style="padding: 8px 0; font-size: 14px; font-weight: 500;">{password}</td>
                      </tr>{phone_row}
                    </table>
                  </td>
                </tr>
              </table>
              <p style="margin: 28px 0 16px 0; font-size: 14px;">Sign in at:</p>
              <p style="margin: 0 0 24px 0;">
                <a href="{login_url}" style="display: inline-block; padding: 12px 24px; background-color: #f0f0f0; color: #333; text-decoration: none; font-size: 14px; border-radius: 6px; border: 1px solid #ddd;">Log in to Tillmate</a>
              </p>
              <p style="margin: 0; font-size: 13px; color: #888;">Or open: <a href="{login_url}">{login_url}</a></p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>"""


def build_plain_text(name: str, email: str, password: str, phone: str, login_url: str) -> str:
    lines = [
        f"Hello {name},",
        "",
        "An account has been created for you. Use the details below to sign in.",
        "",
        f"Username: {name}",
        f"Email: {email}",
        f"Password: {password}",
    ]
    if phone:
        lines.append(f"Phone: {phone}")
    lines.extend(["", f"Sign in at: {login_url}", ""])
    return "\n".join(lines)


def send_email(html: str, plain: str, recipients: list[str]) -> None:
    msg = MIMEMultipart("alternative")
    msg["Subject"] = SUBJECT
    msg["From"] = f"{SMTP_FROM_NAME} <{SMTP_FROM_EMAIL}>"
    msg["To"] = ", ".join(recipients)
    msg.attach(MIMEText(plain, "plain", "utf-8"))
    msg.attach(MIMEText(html, "html", "utf-8"))

    context = ssl.create_default_context()
    with smtplib.SMTP(SMTP_HOST, SMTP_PORT, timeout=30) as server:
        server.ehlo()
        if SMTP_USE_TLS:
            server.starttls(context=context)
            server.ehlo()
        server.login(SMTP_USER, SMTP_PASSWORD)
        server.sendmail(SMTP_FROM_EMAIL, recipients, msg.as_string())

    for recipient in recipients:
        print(f"Sent to {recipient}")


def main() -> None:
    parser = argparse.ArgumentParser(description="Send Franz Tillmate credentials email")
    parser.add_argument("--password", help="Password to include in email (must match DB)")
    parser.add_argument(
        "--generate-password",
        action="store_true",
        help="Generate a random password for the email only (run fix_franz_user.php with same password first)",
    )
    parser.add_argument("--preview", action="store_true", help="Save HTML preview only")
    parser.add_argument("--to", action="append", help="Extra recipient email (repeatable)")
    args = parser.parse_args()

    password = args.password
    if args.generate_password:
        password = generate_password()
        print(f"Generated password (update DB with fix_franz_user.php --password={password!r}):")
        print(password)

    if not password:
        creds_file = Path(__file__).resolve().parent / "franz_credentials.txt"
        if creds_file.exists():
            for line in creds_file.read_text(encoding="utf-8").splitlines():
                if line.startswith("Password:"):
                    password = line.split(":", 1)[1].strip()
                    break
        if not password:
            parser.error("Provide --password, --generate-password, or run fix_franz_user.php first")

    recipients = list(DEFAULT_RECIPIENTS)
    if args.to:
        recipients.extend(args.to)
    recipients = list(dict.fromkeys(recipients))

    html = build_html(USER_NAME, USER_EMAIL, password, USER_PHONE, LOGIN_URL)
    plain = build_plain_text(USER_NAME, USER_EMAIL, password, USER_PHONE, LOGIN_URL)
    PREVIEW_PATH.write_text(html, encoding="utf-8")
    print(f"Preview saved: {PREVIEW_PATH}")

    if args.preview:
        print("Preview only — not sending.")
        return

    send_email(html, plain, recipients)
    print("Done.")


if __name__ == "__main__":
    main()
