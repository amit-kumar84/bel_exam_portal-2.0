"""
================================================================================
 BEL Kotdwar Examination Portal — Documentation Builder (v2)
--------------------------------------------------------------------------------
 Generates three role-specific PDF user guides with refreshed screenshots.

   Guide_1_Student.pdf            — Candidate / student manual
   Guide_2_Admin.pdf              — Examination administrator operations manual
   Guide_3_Developer_Technical.pdf — Developer / technical guide
                                     (file structure, debugging, future updates)

 Owner    : Amit Kumar
 Copyright: (c) 2026 Amit Kumar — All Rights Reserved.
 License  : MIT  (see ../LICENSE)
================================================================================

Usage:
    cd bel_exam_portal/docs
    python3 build_docs.py
"""
import os
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.enums import TA_LEFT, TA_CENTER
from reportlab.lib.units import cm
from reportlab.lib.colors import HexColor
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Image, PageBreak, Table, TableStyle
)
from PIL import Image as PILImage

ROOT = os.path.dirname(os.path.abspath(__file__))
SHOTS = os.path.join(ROOT, "screenshots")

# --- Palette (Indian Government / Defence-PSU formal) ----------------------
NAVY    = HexColor("#0E2A47")
BLUE    = HexColor("#00A9E0")
SAFFRON = HexColor("#FF9933")
GREEN   = HexColor("#138808")
GREY    = HexColor("#475569")
INK     = HexColor("#0F172A")
LINE    = HexColor("#E2E8F0")

# --- Paragraph styles ------------------------------------------------------
styles = getSampleStyleSheet()
H_TITLE = ParagraphStyle("h_title", parent=styles["Title"], fontName="Helvetica-Bold",
                         fontSize=24, leading=28, textColor=NAVY, spaceAfter=4)
H_SUB   = ParagraphStyle("h_sub", parent=styles["Normal"], fontName="Helvetica",
                         fontSize=11, leading=14, textColor=GREY, spaceAfter=18)
H1      = ParagraphStyle("h1", parent=styles["Heading1"], fontName="Helvetica-Bold",
                         fontSize=15, leading=19, textColor=NAVY, spaceBefore=14, spaceAfter=8)
H2      = ParagraphStyle("h2", parent=styles["Heading2"], fontName="Helvetica-Bold",
                         fontSize=12.5, leading=16, textColor=BLUE, spaceBefore=10, spaceAfter=6)
BODY    = ParagraphStyle("body", parent=styles["Normal"], fontName="Helvetica",
                         fontSize=10.5, leading=15, textColor=INK,
                         spaceAfter=6, alignment=TA_LEFT)
BULLET  = ParagraphStyle("bullet", parent=BODY, leftIndent=14, bulletIndent=4, spaceAfter=3)
CODE    = ParagraphStyle("code", parent=BODY, fontName="Courier",
                         fontSize=9.5, leading=13, textColor=NAVY,
                         backColor=HexColor("#F1F5F9"),
                         borderColor=LINE, borderWidth=0.5, borderPadding=4,
                         leftIndent=4, rightIndent=4, spaceAfter=8)
CAPTION = ParagraphStyle("cap", parent=BODY, fontSize=9, leading=11,
                         textColor=GREY, alignment=TA_CENTER, spaceAfter=12)
COVER_BIG = ParagraphStyle("coverbig", parent=styles["Title"], fontName="Helvetica-Bold",
                           fontSize=30, leading=36, textColor=NAVY, spaceAfter=12,
                           alignment=TA_CENTER)


# ---- Helpers --------------------------------------------------------------
def fitted_image(path, max_w_cm=16.0, max_h_cm=10.0):
    if not os.path.exists(path):
        return Paragraph(f"<i>[Missing screenshot: {os.path.basename(path)}]</i>", BODY)
    with PILImage.open(path) as im:
        w, h = im.size
    aspect = w / h
    max_w_pt = max_w_cm * cm
    max_h_pt = max_h_cm * cm
    if (max_w_pt / aspect) <= max_h_pt:
        out_w, out_h = max_w_pt, max_w_pt / aspect
    else:
        out_w, out_h = max_h_pt * aspect, max_h_pt
    return Image(path, width=out_w, height=out_h)


def header_footer(canvas, doc):
    canvas.saveState()
    # Header strip — navy with saffron accent
    canvas.setFillColor(NAVY)
    canvas.rect(0, A4[1] - 1.4*cm, A4[0], 1.4*cm, fill=1, stroke=0)
    canvas.setFillColor(SAFFRON)
    canvas.rect(0, A4[1] - 1.45*cm, A4[0], 0.05*cm, fill=1, stroke=0)
    canvas.setFillColor(HexColor("#FFFFFF"))
    canvas.setFont("Helvetica-Bold", 11)
    canvas.drawString(1.5*cm, A4[1] - 0.95*cm, "BEL KOTDWAR — EXAMINATION PORTAL")
    canvas.setFont("Helvetica", 8.5)
    canvas.drawRightString(A4[0] - 1.5*cm, A4[1] - 0.95*cm,
                           "Government of India · Ministry of Defence · PSU")
    # Footer
    canvas.setFillColor(GREY)
    canvas.setFont("Helvetica", 8)
    canvas.drawString(1.5*cm, 0.9*cm,
                      "Owner: Amit Kumar  ·  License: MIT  ·  v2.0")
    canvas.drawRightString(A4[0] - 1.5*cm, 0.9*cm, f"Page {doc.page}")
    canvas.setStrokeColor(NAVY)
    canvas.line(1.5*cm, 1.2*cm, A4[0] - 1.5*cm, 1.2*cm)
    canvas.restoreState()


def cover_page(title, subtitle, audience):
    s = []
    s.append(Spacer(1, 4.5*cm))
    s.append(Paragraph("भारत सरकार · GOVERNMENT OF INDIA",
                       ParagraphStyle("cgi", parent=COVER_BIG, fontSize=12,
                                      textColor=SAFFRON, spaceAfter=4)))
    s.append(Paragraph("Ministry of Defence · Public Sector Undertaking",
                       ParagraphStyle("cmd", parent=COVER_BIG, fontSize=10,
                                      textColor=GREEN, spaceAfter=14)))
    s.append(Paragraph("BEL KOTDWAR", ParagraphStyle(
        "cb", parent=COVER_BIG, fontSize=14, textColor=NAVY, spaceAfter=4)))
    s.append(Paragraph("EXAMINATION PORTAL", COVER_BIG))
    s.append(Spacer(1, 0.5*cm))
    s.append(Paragraph(title, ParagraphStyle(
        "ct", parent=COVER_BIG, fontSize=22, textColor=BLUE, spaceAfter=8)))
    s.append(Paragraph(subtitle, ParagraphStyle(
        "cs", parent=BODY, fontSize=12, textColor=GREY, alignment=TA_CENTER, spaceAfter=24)))
    s.append(Spacer(1, 2.5*cm))
    s.append(Paragraph(f"Intended audience: <b>{audience}</b>",
                       ParagraphStyle("ca", parent=BODY, alignment=TA_CENTER,
                                      fontSize=11, textColor=NAVY)))
    s.append(Spacer(1, 0.4*cm))
    s.append(Paragraph("Version 2.0  ·  Updated 2026",
                       ParagraphStyle("cv", parent=BODY, alignment=TA_CENTER,
                                      fontSize=10, textColor=GREY)))
    s.append(Spacer(1, 1.0*cm))
    s.append(Paragraph("Owner — Amit Kumar",
                       ParagraphStyle("co", parent=BODY, alignment=TA_CENTER,
                                      fontSize=12, textColor=NAVY,
                                      fontName="Helvetica-Bold")))
    s.append(Paragraph("© 2026 Amit Kumar — All Rights Reserved.  Licensed under MIT.",
                       ParagraphStyle("cc", parent=BODY, alignment=TA_CENTER,
                                      fontSize=9, textColor=GREY)))
    s.append(PageBreak())
    return s


def section(num, name):
    return [Spacer(1, 0.2*cm), Paragraph(f"{num}. {name}", H1)]


def step(no, text):
    return Paragraph(f"<b>Step {no}.</b> {text}", BODY)


def bullets(items):
    return [Paragraph(it, BULLET, bulletText="•") for it in items]


def screenshot(filename, caption=None, max_w=16, max_h=9.5):
    out = [Spacer(1, 0.2*cm),
           fitted_image(os.path.join(SHOTS, filename), max_w_cm=max_w, max_h_cm=max_h)]
    if caption:
        out.append(Spacer(1, 0.15*cm))
        out.append(Paragraph(caption, CAPTION))
    return out


def info_table(rows):
    """rows: list of [label, value] strings."""
    data = [[Paragraph(f"<b>{r[0]}</b>", BODY), Paragraph(r[1], BODY)] for r in rows]
    t = Table(data, colWidths=[5*cm, 11*cm])
    t.setStyle(TableStyle([
        ("BOX",        (0, 0), (-1, -1), 0.5, LINE),
        ("INNERGRID",  (0, 0), (-1, -1), 0.25, LINE),
        ("BACKGROUND", (0, 0), (0, -1), HexColor("#F8FAFC")),
        ("VALIGN",     (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING",  (0, 0), (-1, -1), 6),
        ("RIGHTPADDING", (0, 0), (-1, -1), 6),
        ("TOPPADDING",   (0, 0), (-1, -1), 5),
        ("BOTTOMPADDING",(0, 0), (-1, -1), 5),
    ]))
    return [Spacer(1, 0.15*cm), t, Spacer(1, 0.25*cm)]


# ===========================================================================
# GUIDE 1 — STUDENT / CANDIDATE
# ===========================================================================
def build_guide_student():
    out = os.path.join(ROOT, "Guide_1_Student.pdf")
    doc = SimpleDocTemplate(out, pagesize=A4,
                            leftMargin=1.5*cm, rightMargin=1.5*cm,
                            topMargin=2.0*cm, bottomMargin=1.6*cm,
                            title="BEL Kotdwar Exam Portal — Student Guide",
                            author="Amit Kumar")
    flow = []
    flow += cover_page("Student Guide",
                       "How to log in, take an examination and view your results.",
                       "Candidate / Student")

    flow += section("1", "Before You Begin")
    flow += bullets([
        "Use a desktop or laptop browser (Chrome / Edge / Firefox — latest version).",
        "Allow <b>fullscreen</b> when the exam asks for it. Leaving fullscreen, "
        "switching tabs, right-click and clipboard copy/paste are recorded as violations.",
        "Keep your <b>Hall Ticket</b> handy — you will need your Roll/Staff ID, Date of "
        "Birth and Password.",
        "Stable internet is recommended. Auto-save runs every few seconds, so brief "
        "drops do not cause data loss.",
        "Sit in a quiet, well-lit room. The portal may capture proctoring snapshots.",
    ])

    flow += section("2", "Logging In")
    flow += [step(1, "Open the URL provided by your administrator and click "
                     "<b>Candidate / Student Login</b>.")]
    flow += screenshot("01_landing.jpg",
                       "Figure 2.1 — Landing page → click <b>Candidate / Student Login</b>.")
    flow += [step(2, "Enter your <b>Roll Number / Staff ID</b>, <b>Date of Birth</b> and "
                     "<b>Password</b>. Click <b>Sign In</b>.")]
    flow += screenshot("12_student_login.jpg",
                       "Figure 2.2 — Candidate login screen. Use the हिंदी toggle for Hindi UI.")
    flow += [step(3, "If your account is already logged-in on another device, the portal "
                     "will ask you to confirm. Click <b>End old session and login</b>.")]

    flow += [PageBreak()]
    flow += section("3", "Your Dashboard")
    flow += screenshot("13_student_dashboard.jpg",
                       "Figure 3.1 — Available examinations grouped by status.")
    flow += bullets([
        "<b>Active</b> exams have a <i>Start Exam</i> button — only enabled inside the join window.",
        "<b>Upcoming</b> exams are visible but cannot be started yet.",
        "<b>Closed</b> exams move automatically to <i>My Results</i>.",
        "Each card shows duration, total questions and attempts remaining.",
    ])

    flow += section("4", "Reading Instructions Carefully")
    flow += screenshot("15_student_instructions.jpg",
                       "Figure 4.1 — The instructions screen lists verification, environment "
                       "and proctoring rules.")
    flow += [step(1, "Click <b>Start Exam</b> at the bottom of the instructions only when "
                     "you are ready. The portal will request fullscreen — accept it.")]

    flow += [PageBreak()]
    flow += section("5", "Inside the Exam")
    flow += bullets([
        "Use the <b>Question Palette</b> on the right to jump between questions. Status colours: "
        "<font color='#138808'><b>green</b></font> = answered, "
        "<font color='#1D4ED8'><b>blue</b></font> = marked for review, "
        "<font color='#00A9E0'><b>cyan</b></font> = answered + marked, "
        "<font color='#DC2626'><b>red</b></font> = not answered, grey = not visited.",
        "Click <b>Save &amp; Next</b> to commit an answer (auto-save also runs every few seconds).",
        "Click <b>Mark for Review</b> to flag a question and revisit it later.",
        "The countdown timer at the top right shows time remaining. When it reaches zero, "
        "the exam is auto-submitted.",
    ])

    flow += section("6", "Violations to Avoid")
    flow += bullets([
        "Do <b>not</b> exit fullscreen — press <b>F11</b> to re-enter if you accidentally leave.",
        "Do <b>not</b> switch tabs or windows — every switch is logged.",
        "Right-click and clipboard copy/paste are disabled and counted as violations.",
        "After <b>5 violations</b> (default) the exam is force-submitted. Your administrator "
        "may have set a lower threshold for high-stakes exams.",
    ])

    flow += [PageBreak()]
    flow += section("7", "Submitting & Viewing Results")
    flow += [step(1, "When done, open the <b>Question Palette</b>, scroll to the bottom and "
                     "click <b>Submit Exam</b>. Confirm in the dialog box.")]
    flow += [step(2, "After successful submission you will see a confirmation screen. Click "
                     "<b>My Results</b> to see your score.")]
    flow += screenshot("14_student_results.jpg",
                       "Figure 7.1 — \"My Results\" lists every closed exam with score and date.")

    flow += section("8", "Frequently Asked Questions")
    flow += bullets([
        "<b>I forgot my password.</b> Passwords are not resettable online — please "
        "contact the BEL Kotdwar Examination Controller.",
        "<b>The browser refreshed by mistake.</b> Re-login; the portal will resume your "
        "in-progress attempt and your saved answers will be intact.",
        "<b>I lost internet.</b> Reconnect quickly; the timer keeps running. Saved answers "
        "persist on the server.",
        "<b>How do I switch to Hindi?</b> Click the <b>हिंदी</b> button in the top bar at any time.",
        "<b>The Start Exam button is disabled.</b> The join window has not yet opened "
        "or has already closed. Check the timing on the card.",
    ])

    flow += section("9", "Help Desk")
    flow += [Paragraph(
        "For any technical or examination-related issue please contact the BEL Kotdwar "
        "Examination Controller in person or via your administrator. Do not share your "
        "password with anyone.", BODY)]

    doc.build(flow, onFirstPage=header_footer, onLaterPages=header_footer)
    print(f"✓ {out}")


# ===========================================================================
# GUIDE 2 — ADMIN
# ===========================================================================
def build_guide_admin():
    out = os.path.join(ROOT, "Guide_2_Admin.pdf")
    doc = SimpleDocTemplate(out, pagesize=A4,
                            leftMargin=1.5*cm, rightMargin=1.5*cm,
                            topMargin=2.0*cm, bottomMargin=1.6*cm,
                            title="BEL Kotdwar Exam Portal — Admin Guide",
                            author="Amit Kumar")
    flow = []
    flow += cover_page("Admin Guide",
                       "Day-to-day operations: students, exams, questions, monitoring, results.",
                       "Examination Administrator")

    flow += section("1", "Logging In")
    flow += [step(1, "Open the portal landing page and click <b>Administrator Login</b>.")]
    flow += screenshot("02_admin_login.jpg",
                       "Figure 1.1 — Sign in with your assigned admin email and password.")
    flow += [Paragraph("Your access scope is set by the <b>Super Admin</b>. If a section is "
                       "missing from the sidebar, you do not have permission for it.", BODY)]

    flow += section("2", "Admin Dashboard at a Glance")
    flow += screenshot("03_admin_dashboard.jpg",
                       "Figure 2.1 — Counters, active exam windows, violation hotspots and live attempts.")
    flow += bullets([
        "Top tiles: <b>Students</b> · <b>Exams</b> · <b>Live Attempts</b> · <b>Submitted Today</b>.",
        "<b>Active Examination Windows</b> shows exams open right now with countdown.",
        "<b>Recent Average Scores</b> tracks the last 5 closed exams.",
        "<b>Currently Writing</b> lists candidates whose attempt is in-progress.",
        "<b>Violation Hotspots</b> highlights candidates with proctor events.",
    ])

    flow += [PageBreak()]
    flow += section("3", "Managing Students")
    flow += [step(1, "Open <b>Students</b> from the sidebar.")]
    flow += screenshot("04_admin_students.jpg",
                       "Figure 3.1 — Student list with photo, exams assigned and credentials.")
    flow += [step(2, "Click <b>Add Student</b>. Enter Name, Email, Roll/Staff ID, Date of "
                     "Birth, Category (External / Internal) and (optionally) a candidate "
                     "photo. Tick the exams to assign. A 6-character password is auto-generated "
                     "and shown <b>once</b> for you to share.")]
    flow += [step(3, "Use <b>Bulk Upload (CSV)</b> for batch onboarding. Header format:")]
    flow += [Paragraph("name,email,roll_number,dob,category,password,exam_codes", CODE)]
    flow += [Paragraph("Per-row exam assignment is supported through the optional "
                       "<code>exam_codes</code> column (semicolon-separated).", BODY)]
    flow += [step(4, "From each row's actions: edit profile, reset password, "
                     "e-mail credentials, generate <b>Hall Ticket</b>, or soft-delete.")]

    flow += [PageBreak()]
    flow += section("4", "Creating & Configuring Exams")
    flow += screenshot("05_admin_exams.jpg",
                       "Figure 4.1 — Exam list with code, window, fullscreen and violation caps.")
    flow += [step(1, "Click <b>Create Exam</b>. Provide name, exam code, duration "
                     "(minutes), join window, max attempts, start/end window, total marks "
                     "and bilingual instructions (English + Hindi).")]
    flow += [step(2, "Toggle <b>Fullscreen lockdown</b> and set <b>Max violations</b> "
                     "(default: 5). Reaching the cap triggers a forced submission.")]
    flow += [step(3, "Use <b>Assign Students</b> to attach a cohort to the exam.")]

    flow += section("5", "Adding Questions")
    flow += [step(1, "From the exam row, click <b>Questions</b>.")]
    flow += screenshot("06_admin_questions.jpg",
                       "Figure 5.1 — Question bank with options &amp; correct-answer flags.")
    flow += bullets([
        "Supported question types: <b>MCQ, multi-select, true/false, short answer, numeric</b>.",
        "Marks and (optional) negative marks are stored per question.",
        "Bilingual question text and options are supported (English + Hindi columns).",
        "Bulk-upload templates for every type are available in <code>bulk_formats/</code>.",
    ])

    flow += [PageBreak()]
    flow += section("6", "Live Monitoring of an Exam")
    flow += screenshot("07_admin_live_monitor.jpg",
                       "Figure 6.1 — Live monitor with per-exam statistics.")
    flow += [step(1, "Open <b>Live Monitor</b>. All in-progress + upcoming exams are listed.")]
    flow += [step(2, "Click <b>Open Classroom View</b> to see each candidate's photo, "
                     "live status (Writing / Done / Absent) and accumulated violation count.")]
    flow += [step(3, "Use the QR-lookup search box to find a single candidate by Roll ID.")]

    flow += [PageBreak()]
    flow += section("7", "Results & Exports")
    flow += screenshot("08_admin_results.jpg",
                       "Figure 7.1 — Closed exam results &amp; export.")
    flow += bullets([
        "Filter results by exam name and student.",
        "<b>Export</b> downloads a CSV of all attempts; per-attempt <b>PDF</b> is "
        "available from the action column.",
        "Click any row to drill into question-by-question scoring.",
    ])

    flow += section("8", "Generating Hall Tickets / Admit Cards")
    flow += [step(1, "From the <b>Students</b> list, click <b>Hall Ticket</b> on the "
                     "candidate's row. A printable HTML page opens with QR code and photo.")]
    flow += [step(2, "Use the browser's <b>Print → Save as PDF</b> option to produce the "
                     "downloadable admit card.")]

    flow += section("9", "Tips & Limitations")
    flow += bullets([
        "Non-super admins see only the students they created <b>or</b> students "
        "assigned to exams they have been granted access to.",
        "Permanent deletion is a Super-Admin-only action; you can soft-delete via "
        "the row's trash icon (records move to Trash for restore).",
        "If <b>SMTP not configured</b> banner is shown, ask the Super Admin to set "
        "the SMTP block in <code>includes/config.php</code>.",
        "If a sidebar entry is missing for you, you have no permission for that section. "
        "Ask the Super Admin to grant it via <b>Admin Accounts → Permissions</b>.",
    ])

    flow += section("10", "Help Desk")
    flow += [Paragraph(
        "Bug reports / feature requests should be filed with the developer of record "
        "(Amit Kumar). For deployment-time issues consult the <b>Developer / Technical "
        "Guide</b> shipped in the same <code>docs/</code> folder.", BODY)]

    doc.build(flow, onFirstPage=header_footer, onLaterPages=header_footer)
    print(f"✓ {out}")


# ===========================================================================
# GUIDE 3 — DEVELOPER / TECHNICAL
# ===========================================================================
def build_guide_developer():
    out = os.path.join(ROOT, "Guide_3_Developer_Technical.pdf")
    doc = SimpleDocTemplate(out, pagesize=A4,
                            leftMargin=1.5*cm, rightMargin=1.5*cm,
                            topMargin=2.0*cm, bottomMargin=1.6*cm,
                            title="BEL Kotdwar Exam Portal — Developer / Technical Guide",
                            author="Amit Kumar")
    flow = []
    flow += cover_page("Developer / Technical Guide",
                       "File structure, modular CSS, debugging, deployment and future updates.",
                       "Developer / DevOps")

    flow += section("1", "Tech Stack Overview")
    flow += info_table([
        ["Server",      "PHP 8.0+ (tested on PHP 8.2)"],
        ["Database",    "MariaDB 10.4+ / MySQL 5.7+ (utf8mb4)"],
        ["Web server",  "Apache 2.4 with mod_rewrite — or PHP built-in -S server"],
        ["Frontend",    "Bootstrap 5.3.2 + FontAwesome 6.5.1 (offline-bundled)"],
        ["JavaScript",  "Vanilla JS — no build step required"],
        ["CSS",         "Modular — see assets/css/modules/*.css"],
        ["Email",       "PHPMailer-style SMTP (optional)"],
        ["PDF / QR",    "Browser-print + custom SimpleQRCode.php"],
    ])

    flow += section("2", "Folder Structure (Top-Level)")
    flow += [Paragraph(
        "bel_exam_portal/<br/>"
        "├── admin/                  Admin / Super-Admin web pages<br/>"
        "├── student/                Candidate-facing pages<br/>"
        "├── api/                    JSON endpoints called by JS<br/>"
        "├── includes/               Shared PHP infrastructure<br/>"
        "│&nbsp;&nbsp;&nbsp;├── config.php       DB / SMTP / app constants<br/>"
        "│&nbsp;&nbsp;&nbsp;├── helpers.php      Auth, CSRF, URL, migrations<br/>"
        "│&nbsp;&nbsp;&nbsp;├── lang.php         English / Hindi translations<br/>"
        "│&nbsp;&nbsp;&nbsp;├── header.php       Public + admin masthead<br/>"
        "│&nbsp;&nbsp;&nbsp;├── footer.php       Confirm modal + bootstrap script<br/>"
        "│&nbsp;&nbsp;&nbsp;└── mailer.php       SMTP wrapper<br/>"
        "├── assets/<br/>"
        "│&nbsp;&nbsp;&nbsp;├── css/<br/>"
        "│&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;├── app.css           Master barrel: only @imports<br/>"
        "│&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;└── modules/          14 modular stylesheets<br/>"
        "│&nbsp;&nbsp;&nbsp;├── js/                 Page-specific JS<br/>"
        "│&nbsp;&nbsp;&nbsp;├── lib/                Bootstrap + FontAwesome (offline)<br/>"
        "│&nbsp;&nbsp;&nbsp;└── icons/              BEL logos<br/>"
        "├── bulk_formats/             CSV templates per question type<br/>"
        "├── samples/                  Sample MCQ &amp; student CSVs<br/>"
        "├── debug/                    Self-tests — REMOVE in production<br/>"
        "├── docs/                     This documentation + screenshots<br/>"
        "├── schema.sql                Full DB schema (drops + recreates)<br/>"
        "├── sample_data.sql           Demo data (5 students, 3 exams)<br/>"
        "├── index.php / forgot.php / logout.php<br/>"
        "└── README.md / LICENSE / COPYRIGHT", BODY)]

    flow += [PageBreak()]
    flow += section("3", "Modular CSS — Where to Edit Styles")
    flow += [Paragraph(
        "All visual styling lives in <code>assets/css/modules/</code> and is composed by "
        "<code>app.css</code> through plain <code>@import</code> statements.  This makes "
        "every visual concern locatable in one file, which keeps bug-fixes and future "
        "tab-specific updates contained.", BODY)]
    flow += info_table([
        ["01-base.css",          "Root tokens (colours / fonts / radii), tricolor strip, body type"],
        ["02-layout.css",        "Public masthead, gov bar, sub-bar, footer"],
        ["03-buttons.css",       "All button variants (.btn-navy, .btn-admin, .btn-back, …)"],
        ["04-forms.css",         "Inputs, input-groups, checkboxes, search, validation"],
        ["05-cards.css",         "Generic cards, exam cards, attempt-history, MCQ option list"],
        ["06-tables.css",        "Data tables, results tables, stat cards, page-headers"],
        ["07-modals.css",        "Confirm modal + bulk / add / edit modals"],
        ["08-admin.css",         "Admin sidebar, topbar, layout, mini-list"],
        ["09-student.css",       "Student topbar &amp; main heading"],
        ["10-exam.css",          "Take-exam shell, palette, timer, admit-card print"],
        ["11-dashboard.css",     "Dashboard hero, stats bar, system clock, panels"],
        ["12-login.css",         "Auth split layout for both student &amp; admin login"],
        ["13-notifications.css", "Flash messages, alerts, toasts"],
        ["14-utils.css",         "Focus rings, print styles, reduced-motion, misc"],
    ])
    flow += [Paragraph("<b>Rule of thumb:</b> If you change a button anywhere, edit "
                       "<code>03-buttons.css</code>. If you change the dashboard hero, edit "
                       "<code>11-dashboard.css</code>. The legacy monolithic stylesheet is "
                       "preserved as <code>assets/css/app.legacy.css.bak</code> for reference.", BODY)]

    flow += [PageBreak()]
    flow += section("4", "Database Schema (high level)")
    flow += info_table([
        ["users",              "Admins and students (role-discriminated, soft-deletable)"],
        ["admin_permissions",  "Per-admin permission matrix + view-scope flags"],
        ["exams",              "Exam metadata + per-exam proctor / violation switches"],
        ["exam_assignments",   "Many-to-many: students ↔ exams"],
        ["exam_admin_access",  "Per-exam delegation: admin ↔ exam (view / edit / full)"],
        ["questions",          "Question bank (5 question types, bilingual)"],
        ["question_options",   "Options for MCQ / multi-select (bilingual)"],
        ["attempts",           "One row per student × exam × attempt_no"],
        ["attempt_answers",    "One row per question answered (JSON payload)"],
        ["violations",         "Proctor events captured during an attempt"],
        ["password_reset",     "One-time tokens for password reset"],
        ["admin_activity_logs","Full audit trail of all admin actions"],
    ])

    flow += section("5", "Configuration Reference")
    flow += [Paragraph("All deployment-time settings live in "
                       "<code>includes/config.php</code>:", BODY)]
    flow += info_table([
        ["DB_HOST / DB_PORT",      "MySQL host / port"],
        ["DB_NAME",                "Database name (default <code>bel_exam_portal</code>)"],
        ["DB_USER / DB_PASS",      "DB credentials"],
        ["APP_NAME",               "Display name in headers / mails"],
        ["ADMIN_EMAIL",            "Super-admin seed email"],
        ["ADMIN_PASSWORD",         "Super-admin seed password (used only on first install)"],
        ["APP_TIMEZONE",           "<code>Asia/Kolkata</code> by default"],
        ["MAX_VIOLATIONS",         "Global default; overridable per exam"],
        ["SUPER_VERIFY_QUESTION",  "Developer-set self-edit verification question"],
        ["SUPER_VERIFY_ANSWER_HASH", "SHA-256 hash of the lowercase-trimmed answer"],
        ["SMTP_HOST … SMTP_PASS",  "SMTP credentials (leave blank to disable mailing)"],
        ["PHOTO_DIR / MAX_PHOTO_SIZE", "Candidate photo upload limits"],
    ])

    flow += [PageBreak()]
    flow += section("6", "Local Development & Run")
    flow += [Paragraph("<b>Option A — XAMPP (Windows / macOS)</b>", H2)]
    flow += bullets([
        "Install XAMPP (PHP 8.0+). Start <b>Apache</b> and <b>MySQL</b>.",
        "Copy the <code>bel_exam_portal/</code> folder into <code>xampp/htdocs/</code>.",
        "Open <code>http://localhost/phpmyadmin</code> → Import <code>schema.sql</code>.",
        "Optional: Import <code>sample_data.sql</code> for demo data.",
        "Browse to <code>http://localhost/bel_exam_portal/</code>.",
    ])
    flow += [Paragraph("<b>Option B — Linux (PHP built-in server + MariaDB)</b>", H2)]
    flow += [Paragraph(
        "sudo apt install -y php php-cli php-mysql php-mbstring \\<br/>"
        "&nbsp;&nbsp;php-xml php-curl php-gd php-zip mariadb-server<br/>"
        "sudo systemctl enable --now mariadb<br/>"
        "sudo mysql -u root &lt; schema.sql<br/>"
        "sudo mysql -u root &lt; sample_data.sql   # optional demo data<br/>"
        "cd /path/to/bel_exam_portal<br/>"
        "php -S 0.0.0.0:3000<br/>"
        "# browse to http://localhost:3000/", CODE)]

    flow += section("7", "Per-Tab Debugging Cheat Sheet")
    flow += info_table([
        ["Landing page issues",        "index.php · assets/css/modules/02-layout.css"],
        ["Public buttons / CTAs",      "assets/css/modules/03-buttons.css"],
        ["Admin login look",           "admin/login.php · modules/12-login.css"],
        ["Admin dashboard",            "admin/dashboard.php · modules/11-dashboard.css"],
        ["Student dashboard",          "student/dashboard.php · modules/09-student.css · 05-cards.css"],
        ["Exam interface (lockdown)",  "student/take-exam.php · modules/10-exam.css · assets/js/lockdown.js"],
        ["Live monitor refresh",       "admin/live-monitor.php · api/monitor-feed.php · assets/js/admin-dashboard.js"],
        ["Auto-save during exam",      "api/save-answer.php · assets/js/lockdown.js"],
        ["Violation logging",          "api/violation.php · violations table · helpers.php"],
        ["Bulk upload errors",         "admin/students.php (bulk modal) · modules/07-modals.css"],
        ["PDF / Hall Ticket",          "admin/admit-card.php · @media print rules in 10-exam.css"],
        ["Auth / session",             "includes/helpers.php · users table · ensureSuperAdmin()"],
    ])

    flow += [PageBreak()]
    flow += section("8", "Common Issues & Fixes")
    flow += info_table([
        ["Red \"Database Connection Failed\"",
         "DB_HOST / DB_USER / DB_PASS mismatch or MySQL not running. Check "
         "includes/config.php and the MariaDB service."],
        ["Cannot login as Super Admin",
         "Run schema.sql; the bootstrap row is auto-created on first db() call by "
         "ensureSuperAdmin() in config.php."],
        ["Student dashboard 404 on /student/student/...",
         "base_url() mis-detected the app folder. Pull latest helpers.php — fixed."],
        ["\"Old session already running on another browser\"",
         "Expected behaviour — single-session enforcement. Click "
         "\"End old session and login\"."],
        ["Bootstrap / FontAwesome fails offline",
         "Ensure assets/lib/bootstrap and assets/lib/fontawesome were copied along."],
        ["403 Forbidden on uploaded photos",
         "Apache must follow symlinks; uploads/.htaccess only blocks PHP execution, "
         "not image serving."],
        ["SMTP warning banner persists",
         "Set SMTP_HOST (and credentials) in includes/config.php. Mailing is disabled "
         "by default."],
    ])

    flow += section("9", "Security Notes")
    flow += bullets([
        "Always rotate the seed Super-Admin password immediately after first deploy.",
        "Remove the <code>debug/</code> folder from production.",
        "All SQL access uses prepared statements (<code>PDO::prepare</code>).",
        "Form submissions are CSRF-protected with a per-session token (helpers.php).",
        "Soft-delete is the default; permanent deletion is Super-Admin-only and audit-logged.",
        "Place the application behind HTTPS termination (reverse proxy / ingress).",
        "<code>.htaccess</code> inside <code>uploads/</code> blocks direct PHP execution.",
    ])

    flow += [PageBreak()]
    flow += section("10", "Adding a New Tab / Feature")
    flow += [step(1, "Pick or create a module in <code>assets/css/modules/</code> for the "
                     "feature's styling. Reference it via <code>app.css</code> "
                     "<code>@import</code> if it is brand-new.")]
    flow += [step(2, "Add the PHP page under <code>admin/</code> or <code>student/</code> "
                     "as appropriate. Always start with "
                     "<code>require __DIR__ . '/../includes/header.php';</code> and end "
                     "with <code>require __DIR__ . '/../includes/footer.php';</code>.")]
    flow += [step(3, "If the page calls JSON, place the endpoint under <code>api/</code> "
                     "and prefix every request URL with <code>/api/</code> so reverse "
                     "proxies / Kubernetes ingresses can route it correctly.")]
    flow += [step(4, "Wire it into the sidebar in <code>admin/_shell_top.php</code> with "
                     "<code>data-perm-section</code> + <code>data-perm-action</code> "
                     "attributes if the feature is permission-gated.")]
    flow += [step(5, "Update <code>schema.sql</code> if a new table is required, and add "
                     "an idempotent migration in <code>helpers.php → run_migrations()</code> "
                     "so existing deployments self-upgrade.")]
    flow += [step(6, "Add a CSV template under <code>bulk_formats/</code> if the feature "
                     "supports bulk import.")]
    flow += [step(7, "Document the new tab in this guide (Section 7) and refresh "
                     "screenshots via <code>python3 docs/build_docs.py</code>.")]

    flow += section("11", "Refreshing PDFs After UI Changes")
    flow += [Paragraph(
        "All three guides are generated from this single Python script using ReportLab. "
        "After any visual change:", BODY)]
    flow += [Paragraph(
        "cd bel_exam_portal/docs<br/>"
        "# capture fresh screenshots into ./screenshots/<br/>"
        "# (use Playwright or your browser's screen-capture)<br/>"
        "python3 build_docs.py<br/>"
        "ls Guide_*.pdf", CODE)]
    flow += [Paragraph(
        "Screenshot file names are fixed (<code>01_landing.jpg</code>, "
        "<code>02_admin_login.jpg</code>, …) — check the top of <code>build_docs.py</code> "
        "for the canonical list.", BODY)]

    flow += [PageBreak()]
    flow += section("12", "Default Credentials (Development Only)")
    flow += info_table([
        ["Super Admin",   "admin@belkotdwar.in / Admin@123"],
        ["Admin (demo)",  "rajesh.sharma@belkotdwar.in / Admin@123"],
        ["Admin (demo)",  "priya.verma@belkotdwar.in / Admin@123"],
        ["Student (demo)","Roll BEL-KOT-001, DOB 1998-03-15, Password stud01"],
        ["Student (demo)","Roll BEL-KOT-002, DOB 2000-07-22, Password stud01"],
    ])
    flow += [Paragraph("<b>Never</b> ship the demo credentials to production. The seed "
                       "Super-Admin password should be rotated on first login.", BODY)]

    flow += section("13", "Backup & Disaster Recovery")
    flow += bullets([
        "Schedule a nightly <code>mysqldump bel_exam_portal</code> with rotating retention.",
        "Snapshot the <code>uploads/</code> directory along with the database — candidate "
        "photos live there.",
        "Keep at least one off-site backup (e.g., separate volume / cloud bucket).",
        "Verify backups quarterly by restoring into a staging instance.",
    ])

    flow += section("14", "License & Copyright")
    flow += [Paragraph(
        "© 2026 Amit Kumar — All Rights Reserved.  Released under the MIT License — "
        "see <code>LICENSE</code> for the full text and <code>COPYRIGHT</code> for the "
        "detailed notice (trademarks, third-party components).", BODY)]

    doc.build(flow, onFirstPage=header_footer, onLaterPages=header_footer)
    print(f"✓ {out}")


# ===========================================================================
# Main
# ===========================================================================
if __name__ == "__main__":
    print("Building BEL Kotdwar Exam Portal documentation …")
    build_guide_student()
    build_guide_admin()
    build_guide_developer()
    print("\nDone.")
