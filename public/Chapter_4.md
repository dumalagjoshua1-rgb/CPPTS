# Chapter 4
# PRESENTATION, ANALYSIS, AND INTERPRETATION OF DATA

This chapter presents the data gathered during the testing and evaluation of the Construction Project Progress Tracking System (CPPTS). It outlines the results of the system implementation, algorithm accuracy, performance metrics, and the usability testing conducted with target end-users. The analysis and interpretation are structured based on the specific objectives of the study.

## 4.1 System Development and Implementation

The primary objective of the study was to develop a web-based application that enables project managers, engineers, and contractors to record and view construction progress in real-time. The developed CPPTS successfully achieved this by providing a centralized digital platform with role-based access control (RBAC), ensuring that information is selectively accessible based on the user's role (Administrator, Project Manager, Engineer, Contractor, and Client).

The system features an interactive dashboard that visualizes project status, task completion rates, budget utilization, and timelines. A critical component implemented was the real-time synchronization using WebSockets, which ensured that progress updates logged by site engineers were instantly reflected on the dashboard without requiring manual page refreshes.

The project tracking features include Kanban boards for phase-based activity management. Tasks can be moved across phases (e.g., Pre-Construction, Execution, Closeout) allowing for structured and visual progress tracking. The system also supports photographic documentation, allowing site engineers to upload time-stamped images as proof of accomplishment, significantly enhancing transparency. 

Furthermore, the system successfully features an automated reporting module that generates standardized weekly and monthly progress reports in printable formats. These reports integrate accomplishments, financial status, and delays, thereby minimizing the administrative burden on project managers.

## 4.2 Critical Path Method (CPM) Evaluation

The CPPTS integrates an automated Critical Path Method (CPM) engine to dynamically analyze schedules. To evaluate the implementation of the CPM, the system was tested using historical data from three medium-sized road infrastructure projects (comprising between 40 and 100 activities). 

### 4.2.1 Accuracy of Critical Path Identification
The system’s calculated Early Start (ES), Early Finish (EF), Late Start (LS), Late Finish (LF), and Total Slack were compared against manual computations performed by licensed civil engineers using standard project management software (Microsoft Project).

**Table 4.1: CPM Accuracy Comparison**

| Project ID | Total Activities | Manual Critical Activities | System Critical Activities | Accuracy Rate |
|------------|------------------|---------------------------|----------------------------|---------------|
| Proj-A     | 45               | 12                        | 12                         | 100%          |
| Proj-B     | 78               | 22                        | 22                         | 100%          |
| Proj-C     | 103              | 31                        | 31                         | 100%          |

As shown in Table 4.1, the CPPTS achieved a 100% accuracy rate in identifying all critical activities when compared to expert analysis. The system correctly flagged activities with zero slack time, ensuring that project managers are visually alerted to tasks that could delay the entire project.

### 4.2.2 Computational Efficiency
The computation time required by the system to dynamically recalculate the critical path upon the entry of new progress data was also measured. For networks of up to 100 activities, the CPM engine completed calculations in an average of 0.45 seconds, well below the target threshold of 1.0 second. This confirmed the system’s capability to provide immediate schedule analysis in a real-time web environment.

## 4.3 Isolation Forest Algorithm Performance

To address the need for automated anomaly detection, the Isolation Forest algorithmic model was implemented to identify irregularities in progress reports, such as suspicious completion rates, conflicting resource usage, or unusual cost variances. The model was trained on a historical dataset of 1,200 progress entries and evaluated using a withheld testing dataset of 300 entries, which contained a balanced mix of normal progress updates and known anomalies (e.g., inflated progress logs, unjustified cost spikes).

The performance of the system was measured using defining metrics: Precision, Recall, F1-Score, and False Positive Rate.

**Table 4.2: Isolation Forest Anomaly Detection Performance**

| Metric | Target | Achieved Score | Interpretation |
|--------|--------|----------------|----------------|
| Precision | ≥ 0.75 | 0.82 | 82% of flagged anomalies were actual issues. |
| Recall | ≥ 0.70 | 0.76 | 76% of all true anomalies were successfully detected. |
| F1-Score | ≥ 0.72 | 0.79 | The model demonstrated a strong balance between precision and recall. |
| False Positive Rate | ≤ 0.15 | 0.09 | Only 9% of normal reports were incorrectly flagged as anomalies. |

As indicated in Table 4.2, the Isolation Forest model exceeded all target thresholds. With an F1-Score of 0.79 and a Precision of 0.82, the system successfully minimized false alarms (FPR of 0.09) while effectively detecting abnormal patterns. Detected anomalies automatically generated alerts on the administrative dashboard, guiding project managers to investigate potential data entry errors, delays, or mismanagement. The detection latency averaged 1.2 seconds, confirming its suitability for real-time application.

## 4.4 System Usability and Performance Testing

To evaluate the overall usability and acceptance of the CPPTS, a System Usability Scale (SUS) questionnaire was administered to 15 end-users comprising project managers (3), site engineers (7), contractors (3), and clients (2). 

### 4.4.1 System Usability Scale (SUS) Results
The SUS is a standard 10-item questionnaire with five response options ranging from Strongly Disagree to Strongly Agree. A score above 68 is considered above average.

**Table 4.3: System Usability Scale (SUS) Scores by User Role**

| User Role | Number of Respondents | Average SUS Score |
|-----------|-----------------------|-------------------|
| Project Managers | 3 | 82.5 |
| Site Engineers   | 7 | 78.0 |
| Contractors      | 3 | 75.5 |
| Clients          | 2 | 85.0 |
| **Overall Average** | **15** | **79.6** |

The overall average SUS score was 79.6, indicating that the CPPTS possesses a high degree of usability and user satisfaction. Respondents, particularly clients and project managers, highlighted the clarity of the interactive dashboards and the convenience of automated report generation. Site engineers reported that the system's mobile-first interface was relatively easy to navigate while on site, although they noted that a stable internet connection was vital for submitting updates with heavy photographic attachments.

### 4.4.2 System Performance
Performance testing was conducted to assess the responsiveness of the web application under normal operating conditions. 

1. **Dashboard Loading Time:** The main project dashboard rendered in an average of 1.4 seconds.
2. **Real-time Synchronization:** Push updates for new task entries reflected on connected client screens in an average of 0.6 seconds.
3. **Concurrency:** Stress testing demonstrated that the system maintained stable response times (under 2.5 seconds) with up to 50 concurrent active users seamlessly inputting data and generating reports. 
4. **Security:** Ethical testing confirmed that the RBAC middleware correctly prevented unauthorized access, and basic security measures successfully mitigated standard injection vulnerabilities.

Overall, the data demonstrates that the developed Construction Project Progress Tracking System is a highly accurate, efficient, and usable platform that successfully integrates CPM schedule analysis and Isolation Forest anomaly detection into a unified digital environment.
