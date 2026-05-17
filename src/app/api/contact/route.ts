import { NextRequest, NextResponse } from "next/server";
import nodemailer from "nodemailer";

export async function POST(request: NextRequest) {
    const { name, email, subject, message } = await request.json();

    if (!name || !email || !message) {
        return NextResponse.json({ error: "Missing required fields." }, { status: 400 });
    }

    const transporter = nodemailer.createTransport({
        host: process.env.SMTP_HOST,
        port: Number(process.env.SMTP_PORT) || 587,
        secure: Number(process.env.SMTP_PORT) === 465,
        auth: {
            user: process.env.SMTP_USER,
            pass: process.env.SMTP_PASS,
        },
    });

    await transporter.sendMail({
        from: `"Quadrad Website" <${process.env.SMTP_USER}>`,
        to: "sales@quadrad.bg",
        replyTo: email,
        subject: subject ? `[Quadrad] ${subject}` : `[Quadrad] New message from ${name}`,
        html: `
            <div style="font-family:sans-serif;max-width:600px;margin:0 auto">
                <h2 style="color:#1f7a4d">New Contact Form Submission</h2>
                <table style="width:100%;border-collapse:collapse">
                    <tr><td style="padding:8px 0;color:#64748b;font-weight:600;width:100px">Name</td><td style="padding:8px 0">${name}</td></tr>
                    <tr><td style="padding:8px 0;color:#64748b;font-weight:600">Email</td><td style="padding:8px 0"><a href="mailto:${email}">${email}</a></td></tr>
                    ${subject ? `<tr><td style="padding:8px 0;color:#64748b;font-weight:600">Subject</td><td style="padding:8px 0">${subject}</td></tr>` : ""}
                </table>
                <hr style="border:none;border-top:1px solid #e2e8f0;margin:16px 0"/>
                <p style="color:#1e293b;line-height:1.6;white-space:pre-wrap">${message}</p>
            </div>
        `,
    });

    return NextResponse.json({ success: true });
}
