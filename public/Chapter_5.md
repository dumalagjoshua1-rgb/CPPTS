# Chapter 5
# SUMMARY OF FINDINGS, CONCLUSIONS, AND RECOMMENDATIONS

This chapter presents the summary of the study’s findings, the conclusions drawn based on the results, and recommendations for future improvements. The Construction Project Progress Tracking System (CPPTS) was designed to automate project tracking, detect anomalies using machine learning, and statically determine schedule bottlenecks using the Critical Path Method (CPM).

## 5.1 Summary of Findings

The objective of this study was to design, develop, and evaluate a web-based Construction Project Progress Tracking System that integrated the Critical Path Method for schedule analysis and the Isolation Forest algorithm for anomaly detection. Following the development and rigorous evaluation, the following key findings were established:

1. **System Development and Usability:** The developed CPPTS successfully centralized project data, featuring user-friendly dashboards equipped with real-time tracking, Kanban activity boards, and photographic documentation. The system demonstrated a high degree of usability with an overall average System Usability Scale (SUS) score of 79.6 across 15 respondents (project managers, engineers, contractors, and clients), signifying a highly favorable user reception.
2. **Critical Path Method (CPM) Performance:** The integration of the CPM proved highly effective. The system perfectly identified critical tasks (100% accuracy) across multiple infrastructure projects compared to manual assessments, computing critical paths and slack times dynamically in an average of 0.45 seconds per schedule update. 
3. **Anomaly Detection Effectiveness:** The Isolation Forest algorithmic model exceeded target expectations for identifying unusual or erroneous project updates. The model achieved a Precision of 82%, a Recall of 76%, and an F1-Score of 0.79, while maintaining a low False Positive Rate of 9%. This enabled project managers to receive timely alerts on highly suspicious progress entries related to excessive resource constraints or delayed task completion.
4. **Performance and Synchronization:** The CPPTS performed efficiently during load and stress testing. It comfortably supported up to 50 concurrent users without significant performance degradation. Additionally, real-time tracking via WebSocket technology reduced data synchronization time to less than 0.6 seconds, eliminating discrepancies typically associated with manual progress reporting.

## 5.2 Conclusions

Based on the findings of this study, the following conclusions are drawn:

1. The integration of advanced computational models such as the Critical Path Method (CPM) and the Isolation Forest algorithm into a single, comprehensive web-based platform is technically feasible and highly effective for monitoring construction progress.
2. Replacing traditional, fragmented, and paper-based tracking methods with a centralized platform equipped with role-based access control (RBAC), automated report generation, and real-time visualization significantly improves decision-making, promotes transparency among stakeholders, and reduces administrative overhead.
3. The deterministic capabilities of the CPM, which dynamically highlights schedule bottlenecks, combined with the probabilistic analysis of the Isolation Forest algorithm, forms a powerful synergy that identifies both clear critical delays and hidden anomalous execution patterns.
4. The system is structurally sound, secure, responsive, and widely accepted by end-users in the construction sector based on usability testing feedback.

## 5.3 Recommendations

The following recommendations are offered based on the conclusions and limitations of the study:

1. **Mobile-Native Development with Offline Support:** While the web application is responsive, future developments should include Native Mobile Applications (iOS and Android) featuring robust offline capabilities to allow site engineers to log progress in remote locations without internet access, synchronizing automatically once a connection is established.
2. **Integration of Advanced Predictive AI:** Future researchers can build upon the current system by introducing predictive machine learning algorithms (such as LSTM or Transformer-based models) to forecast future overrun costs or project completion dates, beyond merely detecting current anomalies.
3. **Earned Value Management (EVM) Optimization:** The system could be enhanced by deeper integration with financial and accounting modules to automatically perform Earned Value Management computations, enabling real-time cost-performance index tracking.
4. **Interoperability with Commercial Tools:** Future improvements should explore API interoperability with existing industry-standard Building Information Modeling (BIM) software or enterprise resource planning (ERP) systems to facilitate a more cohesive ecosystem for larger construction firms.
5. **Wider Subject Deployment:** It is recommended that construction firms pilot the CPPTS on a broader range of project types (e.g., residential developments and commercial high-rises) to validate the scalability of the Isolation Forest algorithm effectively on massive datasets involving over 500 concurrent network activities.
