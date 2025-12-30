Automated Grading System via PDF
Overview

The Automated Grading System via PDF is a web-based academic support system designed to assist lecturers in evaluating reflective writing assignments. Students submit assignments in PDF format, the system extracts text using OCR, and an AI language model generates preliminary grades and structured feedback based on predefined rubrics. Lecturers then review, adjust, and approve the final grades.

The system aims to reduce grading workload, improve consistency, and provide faster feedback while maintaining full human oversight.

Key Objectives

Reduce manual grading workload for lecturers

Improve grading consistency and transparency

Provide faster feedback to students

Support ethical and responsible use of AI in education

System Architecture

The system consists of the following components:

Web Application (Laravel): User management, submissions, grading review, and reporting

OCR Module: Converts PDF files into text using Tesseract OCR and pdftoppm

AI Grading Engine: Evaluates extracted text and generates rubric-based feedback

Lecturer Review Module: Allows lecturers to approve or modify AI-generated results

Database: Stores users, submissions, rubrics, and grades (MySQL / Google Sheets)

Automation Layer: n8n workflows inside Docker for background processing

Features

Multi-role access: Admin, Lecturer, Student, Parent

PDF upload and text extraction

AI-assisted grading with rubric-based scoring

Lecturer review and approval workflow

Grade reporting and printing

Homework, attendance, timetable, and exam management

Notice board and email notifications

Technologies Used

Laravel (PHP)

MySQL

AMPPS (Local development server)

Tesseract OCR + pdftoppm

OpenAI / Gemini / Mistral OCR

n8n (Docker-based workflow automation)

GitHub (Version control)

Installation
Prerequisites

PHP 8.1 or higher

Composer

MySQL

AMPPS or similar local server

Docker (for n8n workflow
