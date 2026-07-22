import os
import sys

# Try to import presentation, install if missing
try:
    from pptx import Presentation
except ImportError:
    import subprocess
    print("python-pptx not found. Installing...")
    subprocess.check_call([sys.executable, "-m", "pip", "install", "python-pptx"])
    from pptx import Presentation
from pptx.util import Inches, Pt

prs = Presentation()

def add_slide(title_text, bullet_points):
    slide_layout = prs.slide_layouts[1]
    slide = prs.slides.add_slide(slide_layout)
    title = slide.shapes.title
    title.text = title_text
    
    body_shape = slide.placeholders[1]
    tf = body_shape.text_frame
    
    tf.text = bullet_points[0]
    for point in bullet_points[1:]:
        p = tf.add_paragraph()
        p.text = point

# Slide 1: Title Slide
slide_layout = prs.slide_layouts[0]
slide = prs.slides.add_slide(slide_layout)
title = slide.shapes.title
subtitle = slide.placeholders[1]
title.text = "A Web-Based Construction Project Progress Tracking System\nUsing CPM and Isolation Forest for Anomaly Detection"
subtitle.text = "Researchers:\nJoshua B. Dumalag  |  Jhon Seth Timothy P. Peroz  |  Karl C. Victorino\n\nAdviser: Dr. Emmer P. Ruaya\nNorth Eastern Mindanao State University – Tagbina Campus"

# Slide 2: Background
add_slide("Background of the Study", [
    "Construction is highly complex and resource-intensive.",
    "Many SMEs rely on manual, paper-based reporting.",
    "Manual reporting causes data delays and limited project transparency.",
    "Current commercial platforms are often too expensive or lack intelligent tracking.",
    "Clear need for a web-based, accessible monitoring system integrating Machine Learning."
])

# Slide 3: Statement of the Problem
add_slide("Statement of the Problem", [
    "Absence of an intelligent system combining scheduling with machine learning.",
    "Current manual monitoring leads to:",
    "  - Frequent delays and cost overruns.",
    "  - Discrepancies without automated detection.",
    "  - Inability to dynamically predict bottlenecks."
])

# Slide 4: General Objective
add_slide("General Objective", [
    "To design, develop, and evaluate a web-based Construction Project Progress Tracking System (CPPTS)...",
    "Integrating:",
    "1. Critical Path Method (CPM) for comprehensive schedule analysis.",
    "2. Isolation Forest (Machine Learning) for proactive anomaly detection.",
    "Goal: Intelligent, transparent, and accurate monitoring of construction."
])

# Slide 5: Specific Objectives
add_slide("Specific Objectives", [
    "Develop a real-time web application for progress tracking.",
    "Implement CPM to identify critical tasks and calculate slack time.",
    "Train an Isolation Forest model to flag unusual completion rates, resource usage, or costs.",
    "Create interactive monitoring dashboards and automated reporting.",
    "Implement Role-Based Access Control (RBAC) and a data repository.",
    "Evaluate CPM and AI model accuracy (Precision, Recall, F1-Score)."
])

# Slide 6: Conceptual Framework (IPO)
add_slide("Conceptual Framework (IPO Model)", [
    "INPUT:",
    "  - Work Breakdown Structures (WBS), actual progress data, historical datasets.",
    "PROCESS:",
    "  - Real-time Sync, CPM Engine Analysis, Isolation Forest Scoring.",
    "OUTPUT:",
    "  - Interactive Dashboards, PDF/Excel Reports, Anomaly Alerts, Insights."
])

# Slide 7: Scope and Limitations
add_slide("Scope and Limitations", [
    "SCOPE:",
    "  - Medium-sized infrastructure projects (10-100 activities).",
    "  - Full integration of CPM calculation and Anomaly Detection pipelines.",
    "LIMITATIONS:",
    "  - Web-based system strictly requires internet connectivity.",
    "  - Uses deterministic CPM (Does not use probabilistic PERT).",
    "  - Anomalies flag statistical outliers, requiring expert validation on-site."
])

# Slide 8: Significance of the Study
add_slide("Significance of the Study", [
    "Project Managers/Engineers: Enables proactive prevention of bottlenecks.",
    "Contractors: Ensures efficient resource allocation.",
    "Clients/Owners: Provides transparent oversight, minimizing disputes.",
    "Computer Science: Delivers empirical performance data of Isolation Forest in construction contexts."
])

# Slide 9: Methodology
add_slide("Methodology", [
    "Research Design:",
    "  - Developmental Research Design (DRD) + Quantitative Evaluation.",
    "System Development Model:",
    "  - Iterative Waterfall Model.",
    "Technology Stack:",
    "  - Language/Framework: PHP (Laravel), JavaScript",
    "  - Real-time engine: WebSockets",
    "  - Database: MySQL",
    "  - Artificial Intelligence: Python (Scikit-Learn Isolation Forest)"
])

# Slide 10: Ending / Q&A
slide_layout = prs.slide_layouts[0]
slide = prs.slides.add_slide(slide_layout)
title = slide.shapes.title
subtitle = slide.placeholders[1]
title.text = "Thank You!"
subtitle.text = "We are now open for questions, comments, and suggestions from the panel."

output_path = os.path.join(os.getcwd(), 'public', 'Defense_Presentation.pptx')
prs.save(output_path)
print(f"Presentation successfully saved to: {output_path}")
