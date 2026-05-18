#!/usr/bin/env python3
"""
Standalone script to send Tillmate employee credentials email.
Matches: resources/views/backend/mail/user_details.blade.php

Run locally (server blocks outbound SMTP to Gmail):
  python3 send_alison_credentials_email.py
  python3 send_alison_credentials_email.py --preview   # save HTML only, no send
"""

from __future__ import annotations

import argparse
import smtplib
import ssl
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText
from pathlib import Path

# --- SMTP (from tillmatepos_landlord.mail_settings) ---
SMTP_HOST = "smtp.gmail.com"
SMTP_PORT = 587
SMTP_USER = "harshmodi7705@gmail.com"
SMTP_PASSWORD = "ictvpkcavhblmzkp"  # Gmail app password (spaces removed)
SMTP_FROM_EMAIL = "harshmodi7705@gmail.com"
SMTP_FROM_NAME = "Tillmate"
SMTP_USE_TLS = True

# --- Alison account credentials ---
USER_NAME = "Alison Nairne"
USER_EMAIL = "alisonclarke510@gmail.com"
USER_PASSWORD = "Abc123pqr"
USER_PHONE = "4855074"
LOGIN_URL = "https://applekingsja.usetillmate.com/login"

# Recipients (same email content to each)
RECIPIENTS = [
    "alisonclarke510@gmail.com",
    "harshmaster07705@gmail.com",
]

SUBJECT = "Tillmate: Your account credentials"
PREVIEW_PATH = Path(__file__).resolve().parent / "alison_credentials_email_preview.html"


def build_html() -> str:
  phone_row = ""
  if USER_PHONE:
    phone_row = f"""
      <tr>
        <td style="padding: 8px 0; font-size: 13px; color: #666;">Phone</td>
        <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{USER_PHONE}</td>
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
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td style="padding-bottom: 24px; border-bottom: 1px solid #eee;">
                    <h1 style="margin: 0; font-size: 20px; font-weight: 600; color: #111;">Tillmate Account</h1>
                    <p style="margin: 8px 0 0 0; font-size: 14px; color: #666;">Your login credentials</p>
                  </td>
                </tr>
                <tr>
                  <td style="padding-top: 28px;">
                    <p style="margin: 0 0 20px 0; font-size: 15px; line-height: 1.5; color: #333;">Hello {USER_NAME},</p>
                    <p style="margin: 0 0 24px 0; font-size: 15px; line-height: 1.6; color: #444;">An account has been created for you. Use the details below to sign in.</p>
                  </td>
                </tr>
                <tr>
                  <td>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #fafafa; border: 1px solid #eee; border-radius: 6px;">
                      <tr>
                        <td style="padding: 20px 24px;">
                          <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                              <td style="padding: 8px 0; font-size: 13px; color: #666;">Username</td>
                              <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{USER_NAME}</td>
                            </tr>
                            <tr>
                              <td style="padding: 8px 0; font-size: 13px; color: #666;">Email</td>
                              <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{USER_EMAIL}</td>
                            </tr>
                            <tr>
                              <td style="padding: 8px 0; font-size: 13px; color: #666;">Password</td>
                              <td style="padding: 8px 0; font-size: 14px; font-weight: 500; color: #111;">{USER_PASSWORD}</td>
                            </tr>{phone_row}
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="padding-top: 28px;">
                    <p style="margin: 0 0 16px 0; font-size: 14px; color: #555;">Sign in at:</p>
                    <p style="margin: 0 0 24px 0;">
                      <a href="{LOGIN_URL}" style="display: inline-block; padding: 12px 24px; background-color: #f0f0f0; color: #333; text-decoration: none; font-size: 14px; font-weight: 500; border-radius: 6px; border: 1px solid #ddd;">Log in to Tillmate</a>
                    </p>
                    <p style="margin: 0; font-size: 13px; color: #888;">Or copy this link into your browser:</p>
                    <p style="margin: 6px 0 0 0; font-size: 13px; word-break: break-all;"><a href="{LOGIN_URL}" style="color: #555;">{LOGIN_URL}</a></p>
                  </td>
                </tr>
                <tr>
                  <td style="padding-top: 32px; border-top: 1px solid #eee;">
                    <p style="margin: 0; font-size: 12px; color: #999;">Keep your password secure. If you did not expect this email, contact your administrator.</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>"""


def build_plain_text() -> str:
  return f"""Hello {USER_NAME},

An account has been created for you. Use the details below to sign in.

Username: {USER_NAME}
Email: {USER_EMAIL}
Password: {USER_PASSWORD}
Phone: {USER_PHONE}

Sign in at: {LOGIN_URL}

Keep your password secure. If you did not expect this email, contact your administrator.
"""


def send_email(html: str, recipients: list[str]) -> None:
  msg = MIMEMultipart("alternative")
  msg["Subject"] = SUBJECT
  msg["From"] = f"{SMTP_FROM_NAME} <{SMTP_FROM_EMAIL}>"
  msg["To"] = ", ".join(recipients)

  msg.attach(MIMEText(build_plain_text(), "plain", "utf-8"))
  msg.attach(MIMEText(html, "html", "utf-8"))

  context = ssl.create_default_context()
  with smtplib.SMTP(SMTP_HOST, SMTP_PORT, timeout=30) as server:
    server.ehlo()
    if SMTP_USE_TLS:
      server.starttls(context=context)
      server.ehlo()
    server.login(SMTP_USER, SMTP_PASSWORD)
    server.sendmail(SMTP_FROM_EMAIL, recipients, msg.as_string())

  for r in recipients:
    print(f"Sent to {r}")


def main() -> None:
  parser = argparse.ArgumentParser(description="Send Alison Tillmate credentials email")
  parser.add_argument("--preview", action="store_true", help="Save HTML preview only, do not send")
  args = parser.parse_args()

  html = build_html()
  PREVIEW_PATH.write_text(html, encoding="utf-8")
  print(f"Preview saved: {PREVIEW_PATH}")

  if args.preview:
    print("Preview only — not sending.")
    return

  send_email(html, RECIPIENTS)
  print("Done.")


if __name__ == "__main__":
  main()
