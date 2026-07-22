# Chapters 1 to 3 (Revised to Past Tense)


 A WEB-BASED CONSTRUCTION PROJECT PROGRESS TRACKING SYSTEM USING CRITICAL PATH METHOD AND ISOLATION FOREST FOR DETECTING ANOMALIES





In partial fulfillment of the requirements

For the degree of Bachelor of Science in Computer Studies

In the North Eastern Mindanao State University – Tagbina Campus, 2026



Poblacion, Tagbina, Surigao Del Sur



By:

Dumalag, Joshua B.

Peroz, Jhon Seth Timothy P.

Victorino, Karl C.





Adviser:

Dr. Emmer P. Ruaya



Chapter 1

INTRODUCTION

Construction is one of the most complex and resource-intensive industries, characterized by multiple stakeholders, dynamic working conditions, and strict time and cost constraints. Recent studies indicate that infrastructure projects consistently experience significant cost overruns and schedule delays, with distributions showing systematic patterns across different project types and scales [1]. As industries undergo digital transformation, web-based platforms and cloud services have become essential tools for project management and collaboration. In construction management, progress monitoring is critical for ensuring projects adhere to predefined timelines, quality standards, and contractual specifications.

Despite increasing digitization, many construction firms—particularly small and medium enterprises (SMEs)—continue to rely on traditional methods such as paper-based reporting, manual documentation, and physical meetings [2]. These approaches often result in delayed information dissemination, data inconsistencies, and limited transparency among project stakeholders. While commercial project management systems exist, they are frequently too expensive, overly complex, or inadequate for smaller projects. There is a clear need for a cost-effective, accessible, and user-friendly web application designed specifically for construction progress monitoring.

Although numerous international and local studies have introduced web-based and mobile-enabled monitoring systems for construction projects, several critical gaps remain unaddressed from a computer science perspective. Most existing systems emphasize documentation, reporting, and data visualization but lack intelligent anomaly detection mechanisms, with limited incorporation of machine learning techniques for automated analysis of construction progress data [3], [4]. In particular, there is insufficient research on the application of unsupervised learning algorithms such as Isolation Forest for detecting anomalies in construction progress and performance data, especially with rigorous empirical evaluation using real project datasets [7], [48]. Furthermore, while the Critical Path Method (CPM) is a well-established scheduling technique in construction project management [14], its integration into real-time, web-based monitoring systems with automated bottleneck detection and dynamic schedule updates remains underexplored, particularly in local contexts [33], [34]. Although recent studies demonstrate the effectiveness of CPM in evaluating road maintenance and infrastructure projects, web-based and automated implementations remain limited [33]. 

In addition, many existing prototypes fail to conduct comprehensive algorithm performance evaluations, rarely reporting metrics such as computational efficiency, accuracy, precision, recall, and F1-score [5], [13]. This lack of empirical validation creates uncertainty regarding the practical effectiveness of anomaly detection algorithms for predicting cost overruns and schedule delays in real construction environments [7], [13]. Local studies also frequently omit technical implementation details, including data validation strategies, real-time synchronization mechanisms, database optimization approaches, and machine learning training procedures, thereby limiting system replicability and extensibility [11], [42]. Moreover, there is a notable scarcity of research adopting hybrid approaches that integrate deterministic scheduling methods such as CPM with probabilistic machine learning techniques like Isolation Forest within a unified construction monitoring platform [3], [36]. Consequently, the potential synergistic benefits of combining schedule-based analysis with intelligent anomaly detection for comprehensive project control remain largely unexplored. 

To address these gaps, this study proposed the development of a comprehensive web-based Construction Project Progress Tracking System (CPPTS) that integrates validated data entry, interactive dashboards, automated reporting, real-time synchronization, secure role-based access control, CPM-based scheduling analysis, and Isolation Forest-based anomaly detection. Importantly, the study includes rigorous performance evaluation of both algorithms using actual construction project data, thereby contributing empirical evidence to the fields of construction informatics and intelligent project management systems.

Statement of the Problem

The main problem addressed in this study is the absence of an intelligent, reliable, and integrated web-based system that combines deterministic scheduling analysis with machine learning-based anomaly detection for construction project progress monitoring. Current construction monitoring practices rely on manual documentation across fragmented systems, resulting in delays, discrepancies, and inability to automatically detect irregularities or predict scheduling bottlenecks [2], [11]. These limitations prevent stakeholders from accessing accurate real-time information, identifying potential risks early, and making data-driven decisions.

To address these issues, this study aimed to design, develop, and evaluate a web-based Construction Project Progress Tracking System (CPPTS) that integrates Critical Path Method analysis for schedule optimization and Isolation Forest algorithm for anomaly detection, supported by real-time synchronization, automated reporting, interactive dashboards, and role-based access control.

Objectives of the Study

General Objective

The main objectives of the study was to create a Web-Based Construction Project Progress Tracking System Using CPM and Isolation Forest Algorithm;

To design, develop, and evaluate a web-based Construction Project Progress Tracking System that integrates Critical Path Method for schedule analysis and Isolation Forest algorithm for anomaly detection to enable intelligent, transparent, and accurate monitoring of construction project progress. 

Specific Objectives

To develop a web-based application that enables project managers, engineers, and contractors to record and view construction progress in real time.

To implement Critical Path Method (CPM) analysis that automatically identifies critical activities, schedule bottlenecks, slack times, and potential delays in project timelines. 

To develop and train an Isolation Forest model for detecting anomalies and irregularities in project progress data, including unusual completion rates, inconsistent resource usage, and suspicious reporting patterns. 

To create interactive dashboards that visualize project status, task completion rates, timelines, schedule adherence, critical paths, and detected anomalies.

To implement an automated reporting module that generates standardized weekly and monthly progress reports incorporating CPM analysis results and anomaly detection alerts. 

To implement Role-Based Access Control (RBAC) for securing sensitive information and managing user permissions across different stakeholder types. 

To establish a centralized data repository for storing project details, progress logs, photos, and documentation to ensure auditability and transparency. 

To evaluate the performance of the CPM implementation and the Isolation Forest algorithm using metrics including computation time, accuracy of critical path identification, schedule prediction reliability, precision, recall, F1-score, false positive rate, and detection accuracy on actual construction project data.

To assess the overall system performance through usability testing, functional testing, performance testing, and security testing, focusing on user satisfaction, system responsiveness, and real-time synchronization efficiency.

Theoretical Framework

This study is grounded on several foundational theories and models that guide the development, algorithmic implementation, and evaluation of the proposed CPPTS.

General Systems Theory (GST), introduced by Bertalanffy [16], posits that complex entities operate as interconnected systems composed of interdependent components. Construction projects involve multiple actors, workflows, and information exchanges that must remain aligned for successful execution. Applying GST to CPPTS ensures the system supports integrated workflows, seamless communication, and centralized data management, enabling all stakeholders to operate within a unified digital environment.

Project Management Body of Knowledge (PMBOK) framework [17] emphasizes core project management principles, including scope, schedule, cost, quality, resource, communication, risk, procurement, integration, and stakeholder management. These principles directly inform the design and features of the CPPTS. For instance, schedule and integration management guide the creation of timelines and progress tracking modules, ensuring that tasks are coordinated and project components function cohesively. Communication management underpins real-time reporting and stakeholder coordination, facilitating timely information sharing and informed decision-making. By incorporating these PMBOK principles, the CPPTS promotes structured, controlled, and measurable project processes, aligning with best practices in project management.

709267283072

709267283072

8794748255









704850133350Figure  1: Critical Path Method [56]

704850133350

Critical Path Method (CPM) Theory CPM theory, developed by Kelley and Walker [14], provides a mathematical framework for identifying the longest sequence of dependent activities that determines minimum project duration. CPM enables managers to recognize critical tasks that cannot be delayed without affecting the entire schedule and to calculate slack times for non-critical activities. Recent applications in road maintenance projects demonstrate CPM's continued relevance in modern construction management [33]. This theoretical foundation strengthens the project scheduling and bottleneck detection capabilities of the system.

7092671131

7092671131850790102898









120681740958Figure  2: Anomaly detection using the Isolation Forest technique [55]

120681740958

Anomaly Detection Theory and Isolation Forest Anomaly Detection Theory focuses on identifying irregular or unusual data patterns that deviate significantly from normal behavior. The Isolation Forest algorithm [15] is an unsupervised machine learning technique based on the principle that anomalies are few and different, making them easier to isolate through random partitioning. Systematic literature reviews confirm Isolation Forest's effectiveness across various domains [48], making it suitable for construction progress monitoring where anomalies may manifest across multiple features (time, cost, resources, completion rates).6223002008505

6223002008505

7156184611











1036800352425Figure 3: Delone and McLean Information Systems Success Model diagram [54]

1036800352425



Information Systems Success Model (DeLone &amp; McLean) DeLone and McLean's model [18] highlights system quality, information quality, service quality, system use, and net benefits as metrics for evaluating information system performance. This theory guides CPPTS design by emphasizing accurate data, user-friendly interfaces, reliable performance, and meaningful outputs. High-quality dashboards, automated reports, and synchronized updates align with the model's criteria for successful information systems.









11386384775

11386384775126899578159









1047750200025Figure 4: RBAC model [53]

1047750200025

Role-Based Access Control (RBAC) Theory RBAC Theory [19] establishes rules for controlling access to system resources based on user roles. Applying RBAC to CPPTS ensures that sensitive project data is accessible only to authorized personnel, enhancing system security and protecting project integrity. This is particularly critical given increasing cybersecurity concerns in construction technology [43].

1416933-2125

1416933-2125150495058116











1502092100648Figure 5: System Development Life Cycle [52]

1502092100648

System Development Life Cycle (SDLC) The SDLC framework provides a structured approach including planning, analysis, design, development, testing, deployment, and maintenance [20], [21]. SDLC ensures system creation is iterative and aligned with user requirements, allowing developers to address functional needs, refine interfaces, perform continuous testing, and ensure system reliability throughout its lifecycle.

These theoretical components collectively support the design of a robust, intelligent, secure, and user-centered system that enhances construction progress tracking through advanced computational methods.

Conceptual Framework-9524335893

-952433589389064419100













126063880778Figure 6: IPO Framework of the CPPTS

126063880778

The conceptual framework of the study is grounded in the Input–Process–Output (IPO) model, illustrating how construction project data are transformed through computational processes into actionable management insights. 

The input component consists of diverse construction-related data, including project schedules and Work Breakdown Structures (WBS), daily and weekly progress updates, resource allocation records such as manpower logs and material usage, photographic documentation with timestamps, task completion reports, actual cost and budget information, and historical project datasets used for algorithm training. 

These inputs are processed through an integrated processing layer composed of multiple system modules. Data collection and validation are performed through secure web forms, where authorized users submit project information that is verified via server-side validation to ensure completeness, consistency, and format correctness before storage [9]. Real-time synchronization is achieved using WebSocket-based bidirectional communication, allowing instant propagation of updates to all connected users without polling delays. The CPM analysis engine constructs activity network diagrams based on task dependencies [14], [34], performs forward and backward pass computations to determine earliest and latest start and finish times, identifies critical paths and slack values, detects scheduling bottlenecks, and dynamically updates results as progress data change. In parallel, the Isolation Forest anomaly detection module preprocesses progress data through normalization and encoding, trains an ensemble of isolation trees using historical project data [15], [48], computes anomaly scores for incoming progress entries, flags observations exceeding predefined thresholds, and identifies anomaly patterns related to time, cost, and resource inconsistencies [7]. Processed information is then presented through dashboard visualization, generating interactive charts, Gantt charts, critical path diagrams, and anomaly heatmaps [27], while an automated reporting module compiles weekly and monthly reports integrating CPM outputs, anomaly alerts, and key performance indicators. System security is enforced through role-based access control (RBAC) middleware that validates user permissions for each operation [19], and all validated data are archived in a normalized database structure to support traceability and historical analysis. 

The output component of the framework includes real-time dashboards displaying project progress, critical paths, resource utilization, and anomaly indicators; periodic project status reports containing CPM analysis, completion rates, variance metrics, and detected anomalies; automated alerts and notifications for critical path changes, schedule delays, missed milestones, and abnormal progress patterns; analytical insights such as critical activity lists, slack time summaries, and bottleneck identification; and centralized digital records that provide organized, searchable documentation for auditing and validation purposes.

Scope and Limitations of the Study

This study focuses on the development of a web-based Construction Project Progress Tracking System (CPPTS) with several key capabilities. The system provides user authentication and role-based access control, project and task management with dependency definitions, real-time progress data entry including photo uploads, and an interactive dashboard featuring multiple visualization types. It also supports automated CPM calculations and critical path identification, Isolation Forest-based anomaly detection, automated weekly and monthly report generation, and a centralized document repository. From an algorithmic perspective, the study encompasses the complete implementation of the CPM algorithm, including forward and backward pass calculations, as well as the training, validation, and deployment of the Isolation Forest model for real-time anomaly scoring. The system dynamically recalculates the critical path whenever progress data is updated. Evaluation of the system covers CPM performance, including computation time, accuracy of critical path identification, and schedule prediction reliability; Isolation Forest performance, using metrics such as precision, recall, F1-score, false positive rate, and detection latency; overall system performance, including response time, throughput, concurrent user handling, and synchronization efficiency; and usability aspects, such as user satisfaction, interface intuitiveness, and learning curve.

The data scope of the study includes medium-sized construction projects with 10 to 100 activities, utilizing actual project data from NEMSU-Tagbina engineering projects as well as historical data for algorithm training and validation. Several limitations are acknowledged. The system is optimized for medium-sized projects, and its performance with very large projects of 500 or more activities has not been evaluated. The accuracy of anomaly detection relies on the quality and representativeness of historical data, and while statistical anomalies are detected, the system cannot determine whether they represent actual problems or acceptable variations without expert review. The CPM implementation assumes deterministic activity durations, and does not account for stochastic methods (such as PERT), resource constraints, or leveling. Real-time features require a stable internet connection, as offline functionality is not implemented, and the system does not integrate with existing commercial project management or accounting tools. While anomalies are detected, predictive forecasting of future project outcomes is limited to basic trend analysis. Advanced predictive capabilities demonstrated in recent research [31], [32] are not fully implemented.

Significance of the Study

This study provides significant contributions to multiple stakeholder groups: 

For Computer Science and Software Engineering Researchers: This research contributes empirical evidence on the effectiveness of Isolation Forest algorithm in construction domain, a relatively unexplored application area. It provides technical specifications, implementation details, and performance benchmarks for integrating CPM and machine learning in web-based systems, serving as a reference for future research in construction informatics and intelligent project management systems [4], [12].

For Project Managers and Engineers: The system provides automated critical path identification and anomaly detection capabilities that reduce manual analysis time and improve decision-making accuracy [27], [34]. Real-time dashboards and automated alerts enable proactive management rather than reactive problem-solving, potentially reducing project delays and cost overruns identified in recent studies [1], [13].

For Contractors and Subcontractors: The CPPTS enhances accountability through transparent, auditable progress tracking and automated anomaly flagging. Clear visibility into critical activities helps contractors prioritize tasks effectively. Automated reporting reduces administrative burden, allowing focus on actual construction work [2].

For Clients and Project Owners: Real-time visibility into project progress, critical path status, and detected anomalies empowers clients with accurate information for oversight and decision-making. Transparency reduces disputes and builds trust between owners and contractors. Automated reports provide objective documentation for project audits and compliance. 

For Construction Industry: This study demonstrates practical application of machine learning and advanced algorithms in construction, supporting the industry's digital transformation [12], [25]. The research contributes to the growing body of knowledge on intelligent construction management systems, potentially influencing industry standards and practices.

For Educational Institutions: The system can serve as a teaching tool for construction management and computer science courses, demonstrating practical integration of algorithms, web development, and domain-specific applications. 

Definition of Terms

Critical Path Method (CPM): A project scheduling technique that identifies the sequence of dependent activities determining minimum project completion time. CPM calculates earliest start/finish times, latest start/finish times, and slack times for all activities, highlighting critical activities with zero slack [14], [34].

Isolation Forest Algorithm: An unsupervised machine learning algorithm for anomaly detection that isolates observations by randomly selecting features and split values. Anomalies are isolated closer to the tree root, resulting in shorter average path lengths compared to normal observations [15], [48]. 

Anomaly Detection: The computational process of identifying data points, patterns, or events that deviate significantly from expected behavior. In construction monitoring, anomalies may indicate data entry errors, fraudulent reporting, unexpected delays, or resource mismanagement [7], [8].

Slack Time (Float): The amount of time an activity can be delayed without affecting the project completion date (total slack) or the start of subsequent activities (free slack). Activities on the critical path have zero total slack. 

Critical Activity: A task on the critical path with zero slack time, meaning any delay in this activity directly delays the entire project completion date [34].

Anomaly Score: A numerical value assigned by the Isolation Forest algorithm indicating the degree to which a data point is anomalous. Higher scores indicate greater likelihood of being an anomaly [48]. 

Precision: The proportion of detected anomalies that are actual anomalies (true positives / (true positives + false positives)). High precision means fewer false alarms. 

Recall (Sensitivity): The proportion of actual anomalies that are correctly detected (true positives / (true positives + false negatives)). High recall means fewer missed anomalies. 

F1-Score: The harmonic mean of precision and recall, providing a balanced measure of anomaly detection performance: 2 × (precision × recall) / (precision + recall).

Training Dataset: Historical construction project data used to train the Isolation Forest model, containing both normal progress patterns and known anomalies to establish baseline behavior. 

Feature Engineering: The process of selecting, transforming, and creating input variables (features) from raw data to improve algorithm performance. In this study, features may include completion rate, cost variance, resource usage patterns, and temporal factors. 

False Positive Rate: The proportion of normal data points incorrectly classified as anomalies, indicating the frequency of false alarms in anomaly detection.

Data Synchronization – The process of ensuring that all project data is consistently updated across multiple users and devices in real time. This guarantees that stakeholders work with the most current information, reducing discrepancies and supporting collaborative project management.

Dashboard Visualization – Interactive graphical interfaces presenting project metrics through charts, graphs, timelines, and heatmaps, enabling rapid interpretation of complex project data [27].

Role-Based Access Control (RBAC) – A security mechanism restricting system access based on user roles, ensuring only authorized personnel can view or modify specific data and perform certain operations [19].

Earned Value Management (EVM) – A project performance measurement technique that integrates scope, cost, and schedule to assess project health. While EVM was not fully implemented in this study, it is recognized as a potential enhancement for monitoring overall project performance.

Digital Transformation – The process of moving from manual, paper-based reporting and in-person communication to web-based platforms and digital workflows. Digital transformation enhances project management efficiency, accuracy, and collaboration.

Construction Project Progress Tracking System (CPPTS) – A web-based digital platform designed to monitor, record, and report the real-time status of construction activities. The CPPTS enables stakeholders, including project managers, site engineers, contractors, and clients, to track progress against planned schedules, quality standards, and contractual specifications, while providing interactive dashboards, automated reporting, anomaly detection, and secure access control.

WebSockets – A communication protocol that enables full-duplex, persistent connections between the client and server, allowing real-time data exchange without repeated HTTP requests. This reduces information latency and prevents data inconsistency during simultaneous project monitoring.

RESTful API – An architectural style that enables communication between frontend and backend services using standard HTTP methods such as GET, POST, PUT, and DELETE. The CPPTS utilizes RESTful APIs to handle data transactions, including progress submission, report generation, and user authentication.

Database Normalization – the process of organizing database tables and relationships to minimize data redundancy and improve data integrity. 

Concurrency Handling – the system’s ability to manage multiple users accessing and modifying data simultaneously without conflicts or data loss.

Data Integrity Constraints – Rules enforced at the database level to maintain the accuracy, consistency, and reliability of stored information.

Server-Side Validation – Validation mechanisms performed at the backend to verify the correctness and legitimacy of user inputs before data is processed or stored.

Chapter 2

Related Literature and Studies

Foreign Literature

Web-Based Construction Management Systems and Digital Transformation

The transition from paper-based to digital document management systems has become increasingly critical for construction firms. Recent industry analyses demonstrate that digital construction document management systems significantly improve information accessibility, reduce errors, and enhance collaboration among stakeholders [2]. Construction firms making this transition report substantial improvements in document version control, search capabilities, and regulatory compliance.

Teisserenc and Sepasgozar [25] investigated the adoption of blockchain technology through digital twins in construction during Industry 4.0, analyzing implementation using PESTELS framework. Their findings indicated that while advanced technologies offer significant benefits, adoption challenges related to political, economic, social, technological, environmental, legal, and sustainability factors must be systematically addressed for successful implementation.

Integrated Construction Platforms (ICP) have emerged as comprehensive frameworks for modern project delivery. Althoey et al. [35] developed a comprehensive framework for ICP implementation, demonstrating significant positive effects on project success metrics including cost control, schedule adherence, and stakeholder satisfaction. The study emphasized the importance of systematic implementation approaches and organizational readiness assessment.

Data-driven decision support systems represent the next evolution in construction planning and control. Sheikhkhoshkar et al. [36] proposed a knowledge-based decision support system optimizing construction planning through machine learning integration. Their system demonstrated improved resource allocation, schedule optimization, and risk mitigation capabilities compared to traditional planning methods.





Dashboard Visualization and Decision-Making

Visualization plays a critical role in construction management decision-making processes. Eberhard [27] conducted systematic literature reviews on visualization effects on judgment and decision-making, finding that well-designed visual representations significantly reduce cognitive load and improve decision quality. Interactive dashboards outperformed static reports by 43% in decision accuracy across multiple construction management scenarios.

Critical path diagrams require specialized visualization approaches for effective communication. Comprehensive analyses of critical path diagram design [34] emphasize the importance of clear network representation, intuitive node-link layouts, and interactive features enabling scenario analysis. Modern web-based implementations allow project managers to manipulate schedules dynamically and immediately visualize impacts on critical paths.

Prabhakaran et al. [26] examined challenges of immersive technology use in architecture and construction through systematic reviews. Their research identified key barriers including hardware costs, technical complexity, and limited user training, while documenting significant benefits in design visualization, client communication, and construction coordination when successfully implemented.

Mobile Technology and Field Applications

Mobile technology has fundamentally modernized construction industry operations, enabling real-time data capture, improved communication, and enhanced productivity. Industry reports document how mobile applications transform site management through instant access to drawings, specifications, progress photos, and quality checklists [24], [28]. Mobile-first design approaches specifically tailored for construction management software emphasize field usability, offline capabilities, and simplified interfaces optimized for on-site use [10].

Progressive Web Apps (PWAs) offer promising architectures for construction project management, combining web accessibility with mobile-like functionality. PWA implementations eliminate app store dependencies while providing offline capabilities, push notifications, and device hardware access essential for field operations [30]. This approach addresses connectivity challenges common in remote construction sites.

Real-time tracking frameworks have advanced significantly, enabling comprehensive project monitoring. Radman et al. [45] developed the RealCONs framework for real-time tracking and analysis in construction projects, integrating IoT sensors, mobile devices, and cloud computing. Field deployments demonstrated improved progress monitoring accuracy and reduced reporting delays by 62% compared to traditional methods.

Critical Path Method and Scheduling

CPM Applications in Modern Construction

Critical Path Method remains fundamental to construction scheduling despite technological advances. Comparative analyses of CPM and Earned Value Management (EVM) in road maintenance projects demonstrate CPM's continued effectiveness in identifying schedule-critical activities and optimizing resource allocation [33]. Recent implementations show that automated CPM tools reduce schedule analysis time while improving accuracy in delay prediction.

In-depth analyses of critical path examples provide practical guidance for implementation [34]. These studies emphasize the importance of accurate activity duration estimation, proper dependency definition, and regular schedule updates to maintain CPM effectiveness throughout project lifecycles. Web-based CPM implementations enable collaborative schedule development and real-time critical path visualization.

Aminbakhsh et al. [46] integrated safety risk assessment with construction scheduling using Analytic Hierarchy Process (AHP), demonstrating that schedule optimization must consider safety implications. Their framework balances project duration, cost, and safety objectives, achieving 18% improvement in safety performance while maintaining schedule targets.

Machine Learning and Artificial Intelligence in Construction

Anomaly Detection and Cost Overrun Prediction

Artificial intelligence applications for identifying cost overruns and anomalies have gained significant research attention. Recent studies demonstrate AI's capability to analyze historical project data, identify patterns indicative of cost escalation, and flag anomalous expenditure patterns requiring investigation [7]. Machine learning models trained on diverse construction datasets achieve prediction accuracies exceeding 80% for cost overrun identification.

Machine learning-based frameworks for construction delay mitigation integrate multiple data sources including weather patterns, resource availability, and historical performance [3]. These systems provide early warning alerts enabling proactive intervention before delays materialize. Isolation Forest algorithms specifically demonstrate effectiveness in identifying unusual activity durations and resource consumption patterns requiring management attention.

Yıldırım and Ud Din [13] conducted machine learning-based assessments of construction project delays, comparing multiple algorithms including decision trees, random forests, and gradient boosting. Their research identified critical delay factors and demonstrated predictive model accuracies of 83% for delay occurrence prediction, enabling proactive risk management.

Temporal image analytics offer innovative approaches to abnormal construction activity identification. Lin et al. [8] developed computer vision systems analyzing construction site photos to detect deviations from planned activities, safety violations, and progress anomalies. Their deep learning models achieved 89% accuracy in identifying abnormal conditions from image sequences.

Deep Learning and Advanced Predictive Models

Deep learning applications in construction have expanded rapidly, encompassing cost prediction, schedule forecasting, safety monitoring, and quality control. Comprehensive reviews document deep learning's present status and future innovations across construction domains [12]. Applications range from image-based progress monitoring to natural language processing of project documentation.

Comparative analyses of LSTM, GRU, and Transformer models for construction cost prediction demonstrate the evolution toward sophisticated neural architectures [37]. Transformer-based models incorporating multidimensional feature integration achieve superior prediction performance compared to traditional recurrent networks, with mean absolute percentage errors below 8% on validation datasets.

Predictive analytics in construction encompasses diverse use cases including demand forecasting, resource optimization, and risk prediction [31], [32]. Implementation steps typically involve data collection, preprocessing, feature engineering, model training, and deployment. Common challenges include data quality issues, model interpretability requirements, and integration with existing project management systems.

Elmousalami [38] developed intelligent methodologies for project conceptual cost prediction, demonstrating that ensemble machine learning approaches outperform traditional parametric estimation methods. The research emphasized the importance of appropriate feature selection and model validation to ensure reliable cost predictions during early project phases.

Local Literature

Digital Technology Adoption Challenges

Philippine micro-, small-, and medium-sized enterprises (MSMEs) face significant barriers to digital technology adoption. Comprehensive studies examining barriers, enablers, and challenges during COVID-19 reveal that Filipino construction MSMEs struggle with limited financial resources, inadequate technical infrastructure, and insufficient digital literacy [39]. Only 15-20% of surveyed construction MSMEs had implemented digital project management systems, with most continuing to rely on paper-based processes.

Digital maturity assessment frameworks specifically designed for construction site operations provide structured approaches to evaluating organizational readiness [41]. These frameworks assess technological infrastructure, workforce capabilities, process digitization, and data management practices. Philippine construction firms typically score in lower maturity levels, indicating substantial improvement opportunities.

Cross-border construction logistics face compounded quality assurance challenges, particularly during pandemic conditions. Ghansah et al. [40] modeled critical challenges including communication difficulties, regulatory compliance complexities, and supply chain disruptions. Their research emphasized the need for digital coordination platforms addressing these multifaceted challenges in Southeast Asian construction contexts.





Local Technology Acceptance and Implementation

Technology acceptance studies using established models reveal critical factors influencing Filipino adoption patterns. Mata et al. [44] explored Technology Acceptance Model (TAM) with system characteristics to investigate sustainable Building Information Modeling (BIM) adoption in Philippine AEC industry. Results indicated perceived usefulness (β=0.68, p&lt;0.001), ease of use (β=0.52, p&lt;0.01), and system quality (β=0.45, p&lt;0.05) as significant adoption predictors.

Proposed BIM-Database Management System integrations for start-up construction firms address specific challenges faced by emerging Filipino contractors [42]. These integrated frameworks aim to provide affordable, scalable digital infrastructure suitable for firms lacking extensive IT resources. Implementation guidance emphasizes phased deployment and extensive user training.

Website-based project monitoring systems developed for community-based infrastructure programs demonstrate locally-relevant digital solutions [11]. These systems incorporate features addressing specific Philippine contexts including multilingual interfaces, simplified data entry for low-literacy users, and offline synchronization for areas with unstable connectivity. Stakeholder evaluations show high appreciation for transparency improvements despite technical limitations.

Artificial neural network applications for construction cost forecasting in Philippine Department of Public Works and Highways (DPWH) projects show promising results. Gante et al. [50] developed forecasting models specifically for Region XI Road projects, achieving prediction accuracies suitable for budget planning and cost control. The research highlighted the importance of region-specific training data accounting for local cost factors.

Cybersecurity and Data Privacy

Construction cybersecurity and critical infrastructure protection have become paramount concerns as digital adoption increases. García de Soto et al. [43] examined cybersecurity implications for Construction 4.0, identifying vulnerabilities in connected construction systems and proposing protection frameworks. Their research emphasized that Philippine construction firms must address security concerns proactively to enable safe digital transformation.

Secure IoT system implementations require formal verification methods ensuring reliability and data protection. Haddou-Oumouloud et al. [9] reviewed formal methods applications for IoT security, providing guidance applicable to construction site monitoring systems. Their frameworks address authentication, encryption, and access control requirements for connected construction technologies.

Related Studies

Construction Asset Management and Infrastructure Systems

Bridge infrastructure asset management systems demonstrate advanced machine learning applications in deterioration evaluation. Assaad and El-Adaway [49] compared computational machine learning approaches for infrastructure condition assessment, finding that ensemble methods outperformed individual algorithms. Their systems provide data-driven maintenance prioritization improving resource allocation efficiency.

Genetic algorithm applications extend beyond scheduling to environmental performance optimization. Xu et al. [51] applied machine learning and genetic algorithms to assess and optimize traditional building environmental performance in China, achieving 22% improvement in energy efficiency through algorithmic optimization of design parameters.

Literature Synthesis and Research Gaps

Existing literature demonstrates substantial progress in web-based construction management, CPM applications, machine learning integration, and digital transformation. However, critical gaps persist:

Limited Integration Studies: Few investigations examine unified systems combining CPM with machine learning anomaly detection [3], [36]. Most research addresses these areas independently, missing potential synergistic benefits of integrated approaches.

Sparse Rigorous Evaluation: Comprehensive algorithm performance evaluation using actual construction data remains rare [5], [13]. Many studies employ simulated datasets or limited field validations, constraining practical applicability assessments.

Local Context Underrepresentation: Philippine-specific research focuses predominantly on adoption barriers rather than advanced analytical capabilities [39], [44]. Contextual factors affecting algorithm performance in developing country construction remain underexplored.

Implementation Detail Deficiencies: Technical specifications for deploying CPM and Isolation Forest in production web systems are often underspecified [11], [42], hindering reproducibility and incremental research advancement.

User-Centered Design Gaps: Investigations adequately addressing usability, mobile-first design, and user acceptance in construction contexts—particularly for algorithm-driven systems—remain limited [10], [44].

This research addresses identified gaps by developing and rigorously evaluating a web-based system integrating CPM and Isolation Forest, using actual Philippine construction project data, with systematic attention to usability, technical implementation transparency, and practical deployment considerations.

Literature MapTable 1: Literature Map

Thematic Field

Focus / Key Concepts

Foreign Literature

Local Literature

Key Findings / Implications

Technology and System Design

Web-based systems, mobile applications, real-time data synchronization, digital documentation

[2], [10], [24], [28] – Web-based and mobile construction platforms, mobile-first design, and progressive web apps enabling real-time reporting and data accessibility

[11], [42] – Website-based monitoring systems and BIM–DBMS integration prototypes for construction projects

Web and mobile platforms significantly improve accessibility, timeliness of updates, and documentation efficiency. Successful adoption depends on reliable internet connectivity, usability, and scalable system architecture.

Project Management and Scheduling

CPM, dashboards, KPIs, reporting standards, schedule control

[14], [17], [33], [34], [31] – CPM theory, performance evaluation using CPM and EVM, real-time project tracking frameworks

[31] – CPM and EVM applied to road maintenance projects in the Philippines

Digital project management tools enhance schedule visibility, delay detection, and decision-making. However, real-time and web-based CPM implementations remain limited, particularly in local settings.

Artificial Intelligence and Analytics

Machine learning, anomaly detection, delay prediction, cost forecasting

[3], [4], [5], [7], [8], [13], [15], [48] – ML frameworks for delay mitigation, anomaly detection, Isolation Forest, and predictive analytics in construction

[12], [46], [48]– ANN-based cost forecasting for DPWH road projects

AI techniques improve prediction accuracy for delays, cost overruns, and abnormal progress patterns. However, most studies lack integration with operational monitoring systems and real-time deployment.

User Training and Technology Adoption

Human factors, system usability, digital skills, acceptance

[6], [10], [20], [42] – Innovation integration, mobile usability, IS success model, and BIM adoption using TAM

[39], [42] – Digital adoption challenges and BIM acceptance in the Philippine context

User training, perceived usefulness, and ease of use strongly influence system effectiveness. Limited digital skills and resistance to change remain barriers in local construction environments.



System Outcomes and Governance



Efficiency, transparency, accountability, security, compliance



[1], [9], [27], [29], [43], [50] – Improved transparency, visualization-supported decision-making, cybersecurity, and data governance



[11], [52] – Improved documentation practices and compliance with data privacy regulations



Web-based systems enhance transparency, accountability, and auditability. Security, privacy, and governance mechanisms are essential to ensure trust and regulatory compliance.

Chapter 3

Methodology

This chapter described the methods and procedures that was utilized during the development of the Construction Progress Tracking Web Application. It covers the research design, the steps in developing the system, the architecture of the system, the data requirements, the technologies and tools used, and the evaluation strategies to be adopted in this study.

Research Design

This study would adopt a Developmental Research Design (DRD) combined with quantitative evaluation, which is appropriate for the design, development, and empirical assessment of an intelligent web-based software system [20], [21]. Developmental research emphasizes the systematic creation, testing, and refinement of functional artifacts, particularly information systems intended to address practical problems. The integration of quantitative evaluation would enable objective measurement of system performance, usability, and algorithm accuracy, ensuring that the developed system is both functional and empirically validated.

The primary objective of this research is to design and develop a web-based Construction Project Progress Tracking System that would support real-time construction monitoring through the integration of Critical Path Method (CPM) scheduling analysis and Isolation Forest–based anomaly detection. The developmental approach would allow the system to be refined iteratively, while continuous evaluation would ensure that the system meets both technical and user requirements. The research process was conducted through six major phases, namely requirements analysis, system design, algorithm development and training, system implementation, testing and evaluation, and documentation.

The research process wasgin with the requirements analysis phase, which would aim to identify both functional and non-functional requirements of the CPPTS. Data was gathered through stakeholder consultations involving project managers, engineers, and contractors, as well as a review of existing construction documents and monitoring practices. This phase would determine the essential features of the system, including real-time progress data entry, interactive dashboards, CPM-based scheduling analysis, automated anomaly detection, role-based access control, automated reporting, and a centralized digital repository. Non-functional requirements such as system performance, security, scalability, usability, and reliability would also be defined to ensure the robustness of the application.

Following the requirements analysis, the system design phase would define the overall structure and behavior of the system. This phase would involve the development of system architecture models that illustrate the interaction between the frontend, backend, database, and analytical components. Database schemas was designed to support structured storage of project schedules, progress records, cost data, and historical datasets. Workflow models and algorithm process flows would describe how CPM calculations and Isolation Forest anomaly detection are integrated into the system. User interface wireframes would also be prepared to ensure intuitive navigation and effective visualization of project information.

The algorithm development and training phase would focus on implementing the analytical core of the CPPTS. The CPM engine was developed to construct activity networks based on project tasks and dependencies, perform forward and backward pass calculations, identify critical paths, and compute slack times. These computations would dynamically update as new progress data is entered into the system. In parallel, the Isolation Forest model was trained using historical construction project data. Preprocessing techniques such as normalization and feature encoding was applied prior to training to ensure data consistency. The trained model would generate anomaly scores for incoming progress records, enabling the system to flag abnormal patterns related to delays, cost deviations, and resource inconsistencies.

The system implementation phase would translate the system design into a fully functional web application. This phase would involve the development of the frontend interface for data entry, dashboards, and reports, as well as the backend services responsible for data processing, business logic, and system security. A centralized database was implemented to store validated project data, while real-time synchronization mechanisms was integrated to ensure that updates are instantly reflected across all connected users. The CPM and Isolation Forest modules was embedded into the system workflow to provide automated schedule analysis and anomaly detection.

After implementation, the testing and evaluation phase was conducted to assess the quality, reliability, and effectiveness of the CPPTS. Functional testing would verify that all system features operate as intended, while performance testing would evaluate response time, real-time synchronization efficiency, and system stability. Usability testing was performed to assess user satisfaction and ease of use. In addition, algorithm-specific evaluations was conducted to measure the accuracy, precision, recall, F1-score, and computational efficiency of the Isolation Forest model. The CPM module would also be validated by comparing computed schedules and critical paths with actual project progress data.

Finally, the documentation phase would involve the preparation of comprehensive technical and user documentation. This would include system architecture diagrams, database designs, algorithm specifications, user manuals, evaluation results, and research findings. The documentation would ensure that the CPPTS can be maintained, enhanced, and adopted in future construction projects, while also serving as a reference for researchers and practitioners interested in intelligent construction monitoring systems.

System Development Method

3257542540

3257542540396938521469354030345213804540151042165350404558521653502010410159448541346778961















674850294937Figure 7: Iterative Waterfall Model [51]

674850294937



During system development, the Iterative Waterfall Model was applied to guide the structured and phased development of the Construction Project Progress Tracking System (CPPTS). This model follows a sequential flow of development activities while allowing feedback and refinement between phases, making it suitable for systems that require clear documentation, algorithm validation, and controlled iteration. The approach ensures that each development stage is completed and reviewed before proceeding, while still permitting revisions based on evaluation results and stakeholder feedback.

The development process wasgin with the requirements analysis phase, where all functional and non-functional requirements of the CPPTS was finalized. These requirements include progress data entry, dashboard visualization, automated reporting, CPM-based scheduling analysis, Isolation Forest–based anomaly detection, real-time synchronization, and role-based access control. The outputs of this phase would serve as the baseline for subsequent stages and was reviewed to ensure completeness and clarity before moving forward.

Following requirements analysis, the system design phase would translate the identified requirements into detailed technical specifications. This phase would involve designing the system architecture, database schemas, data flow diagrams, and module interactions. Particular emphasis was placed on defining the CPM computation workflow, anomaly detection pipeline, and access control mechanisms. Design outputs was reviewed and refined iteratively to ensure consistency with the requirements and feasibility of implementation.

The implementation phase would involve the actual development of the system components based on the approved design. Frontend interfaces was coded to support progress entry, dashboards, and reporting features, while backend logic was implemented using Laravel to handle data processing, business rules, security, and algorithm integration. Database structures was created to support validated data storage, historical data archiving, and real-time updates. As each module is completed, preliminary reviews was conducted to identify potential issues before full system integration.

After implementation, the testing phase was carried out to verify the correctness and reliability of the system. Unit testing was performed on individual modules, followed by integration testing to ensure seamless interaction among system components. Functional testing would confirm that system features meet specified requirements, while performance testing would evaluate responsiveness, real-time synchronization efficiency, and system stability. Algorithm-specific testing would assess the accuracy and effectiveness of the CPM analysis and Isolation Forest anomaly detection.

The evaluation and refinement phase would allow feedback from testing results and user assessments to be incorporated into earlier stages when necessary. Identified issues or enhancement opportunities may trigger revisions in design or implementation, following the iterative nature of the model. Stakeholders such as project managers, engineers, and contractors would participate in system validation by providing feedback on usability, clarity of outputs, and practical usefulness. These inputs was used to refine the system iteratively, ensuring alignment with real-world construction monitoring needs.

Finally, the documentation phase would consolidate all technical and user-related materials, including system architecture diagrams, database designs, algorithm descriptions, test results, and user manuals. This would ensure that the CPPTS is well-documented, maintainable, and scalable for future enhancements. By using the Iterative Waterfall Model, the development process achieves a balance between structured progression and controlled iteration, resulting in a robust, reliable, and user-centered construction project monitoring system.

Data Collection Methods

This study would utilize both primary and secondary data sources to support comprehensive system development and rigorous algorithm evaluation. The combination of empirical construction project data, stakeholder input, and scholarly references would ensure that the proposed Construction Project Progress Tracking System (CPPTS) is technically sound, contextually relevant, and empirically validated.

Primary data was collected from construction project records obtained from engineering projects, which was provided by licensed engineers. These data would include detailed project schedules containing activity lists, dependencies, and planned durations covering the period 2022 to 2025, as well as Work Breakdown Structures (WBS). Daily and weekly progress reports comprising a minimum of 500 entries was gathered, together with photographic documentation containing timestamps and descriptive annotations. Additional datasets would consist of manpower deployment logs, material consumption records, actual cost and budget information, quality inspection reports, approved change order documentation, and documented delay incident records with identified causes. These datasets would serve as the foundation for real-time monitoring, CPM-based schedule analysis, and system validation.

To support Isolation Forest–based anomaly detection, historical progress data from three to five completed construction projects was used as the training dataset, consisting of at least 800 progress records. Features was extracted in accordance with established anomaly detection literature [7], [48], including temporal indicators (such as day of the week, project phase, and elapsed project time), progress metrics (completion percentage, progress rate, and acceleration), resource-related attributes (manpower variance, material usage, and equipment utilization), cost indicators (cost variance and cost-to-progress ratios), and schedule-related features (planned versus actual duration and critical path membership). Additional consistency and quality-related attributes—such as reporting regularity, rework percentages, and inspection pass rates—would also be included. Known anomalous records, including data entry errors, confirmed fraudulent reports, and unusual delays with documented causes, was used strictly for validation and performance assessment.

A validation dataset was formed from recent project data covering 2024 to 2025, which was withheld from model training to ensure unbiased evaluation. This dataset would include at least 200 progress entries with verified ground-truth labels and a balanced representation of both normal and anomalous cases. The validation dataset was used to assess algorithm performance using quantitative metrics such as accuracy, precision, recall, F1-score, and computational efficiency.

In addition to numerical data, stakeholder input was gathered through semi-structured interviews involving six to ten participants, including project managers, engineers, contractors, and clients. Each interview would last approximately 30 to 45 minutes and would focus on existing challenges in progress monitoring, desired system features, acceptable response times, critical information needs, and trust in algorithm-generated insights. Interviews was audio-recorded with informed consent, was transcribed, and was analyzed using qualitative thematic coding to inform system requirements and usability design.

Sample Primary Data Table

Table 2: Sample Primary Data

Date

Activity ID

Planned %

Actual %

Manpower

Remarks

2025-03-01

A1

40%

25%

6

Delay due to weather



Secondary data was obtained from peer-reviewed academic literature published between 2020 and 2025, including journal articles and conference proceedings related to Critical Path Method (CPM), anomaly detection, construction informatics, and machine learning applications in construction [12], [27]. Technical documentation would also be consulted, including Scikit-learn resources for Isolation Forest implementation [48], Laravel framework documentation for backend development, WebSocket protocol specifications for real-time synchronization, and MySQL database optimization references. Furthermore, established standards and regulatory documents—such as the PMBOK Guide [17], the Data Privacy Act of 2012 (RA 10173) [52], and recognized software engineering standards [20], [21]—was referenced to ensure compliance, data security, and methodological rigor.

Sample Secondary Data Table

Table 3: Sample Secondary Data

Activity  ID

Duration (days)

Predecessor

Baseline Finish

A1

10

–

Day 10

A2

7

A1

Day 17



Tools &amp; Technologies

Table 4: Development Environment and Tools

Component

Technology / Tool

Purpose

Frontend

HTML5, CSS3, JavaScript

Structure, styling, client-side logic



Tailwind CSS

Responsive design, easy styling



Chart.js

Dashboard charts and graphs

Backend

PHP

Server-side programming



Laravel

MVC framework, routing, authentication



Laravel Echo / Pusher

Real-time updates via WebSocket

Database

MySQL

Store project data, schedules, progress reports



Redis (optional)

Cache frequently accessed data for performance

Machine Learning

Python

Algorithm implementation



Scikit-learn

Isolation Forest for anomaly detection [15], [48]



Pandas / NumPy

Data manipulation and numerical computations

Integration

Flask / FastAPI

Expose ML model as API for backend

Development Tools

Git

Version control



Visual Studio Code

IDE for development

Testing

PHPUnit

Backend testing



Laravel Dusk (optional)

End-to### **System Architecture**

The **CPPTS** adopts a modern client-server architecture designed for high availability and real-time responsiveness. As illustrated in Figure 8, the system follows an Input-Process-Output (IPO) structure, ensuring that field data is systematically transformed into actionable project insights.

![IPO Diagram](file:///C:/Users/Joshua%20Dumalag/.gemini/antigravity/brain/8cb4187d-8381-42ad-997e-f54856b18dac/cppts_ipo_simple_1773718284351.png)
*Figure 8: System Architecture (IPO Model)*

The frontend serves as the interaction layer for engineers and managers, while the backend processes complex Critical Path Method (CPM) calculations and Isolation Forest anomaly detection. Real-time notifications and centralized database storage ensure data consistency across all project stakeholders.

### **System Workflow**

The operational flow of the **CPPTS** is designed to ensure data integrity through a combination of automated validation and administrative oversight (Figure 9):

![System Workflow](file:///C:/Users/Joshua%20Dumalag/.gemini/antigravity/brain/8cb4187d-8381-42ad-997e-f54856b18dac/cppts_system_workflow_simple_1773718246343.png)
*Figure 9: Refined System Workflow Diagram*

1.  **Authentication**: Users are identified via Role-Based Access Control (RBAC).
2.  **Activity Selection**: Users navigate to the Activity Kanban Board for their assigned phase.
3.  **Submission**: Progress data (quantity, remarks) is submitted for evaluation.
4.  **Automated Check**: The system classifies the submission as "Normal" or "Anomalous/Sensitive."
5.  **Conditional Approval**: Normal updates are processed automatically, while flagged updates trigger the **Edit Approval Workflow** for administrative review.
6.  **Recalculation**: Validated data triggers an immediate recalculation of all project and phase progress metrics.
7.  **Synchronization**: Updates are pushed to the live dashboards and recorded in the audit logs.

Data Requirements

The Construction Project Progress Tracking System (CPPTS) would require several key datasets to function effectively. These include project details and timelines, which provide information on the scope, schedule, and milestones of construction projects. Daily and weekly progress reports was collected to track ongoing activities and task completion rates. Additionally, material and labor logs would record the usage of resources and workforce allocation, enabling accurate monitoring of project efficiency. Photographic documentation would also be uploaded to visually verify site progress and support accountability. To ensure consistency and clarity in handling these datasets, a data dictionary was created, defining the attributes, formats, and relationships of each data element, thereby facilitating proper data entry, storage, processing, and retrieval within the system.

System Features

The proposed Construction Project Progress Tracking System (CPPTS) would provide real-time progress monitoring through live data synchronization, ensuring that all stakeholders access the same updated project information. Interactive dashboards would visually present accomplishments, delays, manpower deployment, and material usage to support quick interpretation of project status. The system would generate automated weekly and monthly reports in PDF or Excel format, standardizing documentation and reducing manual reporting efforts. Image-based verification would allow users to upload site photos with timestamps and descriptions, enhancing accountability and auditability. Additionally, a centralized data repository would securely store all project-related documents, logs, and reports, ensuring organized data management and easy retrieval.



Requirements Gathering

In this study, the researchers would conduct requirements gathering to determine the functional and non-functional needs of the proposed Construction Project Progress Tracking System (CPPTS). This was done through interviews and consultations with project engineers, project managers, and other relevant stakeholders to identify current challenges in construction monitoring. The researchers would also review existing project documents such as progress reports, photos, schedules, and logs to understand the current reporting workflow. The information gathered was used to establish the system requirements, including data inputs, process flows, necessary features, and performance expectations, which would guide the design and development of the CPPTS.

System Design

For the system design, the researchers would prepare several design models to serve as the blueprint for the CPPTS. A Use Case Diagram was developed to identify the system actors—such as administrators, project engineers, contractors, and stakeholders—and their interactions with the system. Data Flow Diagrams (Level 0, 1 and Level 2) was created to illustrate the movement of data throughout the system, from input to processing and output. An Entity–Relationship Diagram (ERD) would also be designed to define the structure of the database, including the entities, attributes, and relationships needed to store project information. Additionally, wireframes and interface prototypes was produced to visualize the layout, navigation flow, and user experience of the proposed CPPTS. These design artifacts would guide the next phase of system development.















Use Case Diagram   

45243844279

45243844279566738130004





















217650142875Figure 10: Use Case Diagram

217650142875

The use case diagram presents the functional scope of the proposed Construction Project Progress Tracking System (CPPTS) and illustrates how different user roles—Administrator, Project Engineer, Contractor, and Client—would interact with the system. All users was required to authenticate through the login process, after which access to system features was controlled using role-based access control (RBAC). The Administrator would manage user roles, validate data entries, and maintain centralized access to the project repository to ensure data integrity and system security. Contractors and clients would primarily interact with the system by viewing dashboards and retrieving project data, enabling transparent monitoring of project status and progress.

Project engineers was responsible for inputting progress data, which was synchronized in real time across the system. Submitted data was automatically analyzed using an Isolation Forest–based anomaly detection mechanism to identify irregularities or potential delays, triggering alerts and notifications when necessary. The system would also allow authorized users to upload images and reports and generate project reports based on centralized data. Overall, the use case diagram demonstrates a secure, real-time, and role-driven system design that supports efficient progress monitoring, automated analysis, and informed decision-making in construction projects.

Data Flow Diagram (DFD)

Level 0 DFD (Context Diagram)-6349304800

-6349304800

1055095715











Figure 11: Level 0 Data Flow Diagram

Level 1 DFD: Functional Decomposition of CPPTS

![Level 1 DFD](file:///C:/Users/Joshua%20Dumalag/.gemini/antigravity/brain/8cb4187d-8381-42ad-997e-f54856b18dac/cppts_level1_dfd_simple_1773719430430.png)
*Figure 12: Level 1 Data Flow Diagram*




























### **Level 2 DFD: Decomposing Progress Tracking & Anomaly Detection**

![Level 2 DFD](file:///C:/Users/Joshua%20Dumalag/.gemini/antigravity/brain/8cb4187d-8381-42ad-997e-f54856b18dac/cppts_level2_dfd_3_0_simple_1773719609944.png)
*Figure 13: Level 2 Data Flow Diagram (Process 3.0)*



Entity–Relationship Diagram


























### **Entity–Relationship Diagram (ERD)**

![Entity-Relationship Diagram](file:///C:/Users/Joshua%20Dumalag/.gemini/antigravity/brain/8cb4187d-8381-42ad-997e-f54856b18dac/cppts_erd_refined_simple_1773720866932.png)
*Figure 14: Final Entity-Relationship Diagram*

The database schema of the **CPPTS** is designed to maintain a strict hierarchy from project management down to individual field-level updates. As shown in Figure 14, the **Users** entity serves as the foundation, where Role-Based Access Control (RBAC) determines project ownership and task assignments. Each **Project** acts as a top-level container, holding multiple **Phases** (e.g., Earthworks, Sub-base). These phases are further decomposed into specific **Tasks** (Activities), which represent the individual line items of the budget and the nodes in the Critical Path Method (CPM) graph. 

The dynamic portion of the schema centers around the **Task_Updates** entity, which records every progress submission from the field. Each update is linked to a **Task** and can be associated with multiple **Documents** (primarily site photos for visual verification). This relationship is critical for the system’s auditing capabilities, as it ties photographic evidence directly to a specific timestamped progress entry. Additionally, the schema incorporates specialized entities for the system's "smart" features: **Activity_Edit_Requests** manage the validation of sensitive changes, while **Timeline_Extensions** track approved adjustments to phase durations. This relational structure ensures that every change—whether it is a standard progress log or a sensitive edit—is fully traceable and logically consistent within the project’s Work Breakdown Structure (WBS).

Wireframes / Prototypes

311122-75923

311122-75923

Figure 15: Landing Page296105251020

296105251020



Figure 16: Login Form

324241-73512

324241-73512

Figure 17: Register Form317207233387

317207233387



Figure 18: Dashboard314325238125

314325238125



Figure 19: Main Workspace

471952-73512

471952-73512

Figure 20: Budget and Cost401613246282

401613246282



Figure 21: Documents and Specs401613227428

401613227428



Figure 22: Teams and Access

323850-55244

323850-55244414655-634















Figure 23: Reports and Analysis

In this study, the researchers would create wireframes and prototypes to visualize the layout and functionality of the Construction Project Progress Tracking System (CPPTS). These wireframes would outline the arrangement of interface elements such as navigation menus, data entry forms, dashboards, reports, and alert notifications. The prototype would present an initial simulation of how users—such as administrators, project engineers, contractors, and stakeholders—would interact with the system. Designing these early interface drafts ensures that the system was user-friendly, intuitive, and aligned with the needs of construction personnel. The wireframes would also serve as a guide during frontend development and help stakeholders review the proposed interface before full system implementation.

System Development

The system development phase of the Construction Project Progress Tracking System (CPPTS) would involve the coordinated creation of its frontend, backend, database, and computational modules for project monitoring. The researchers wasgin by developing the frontend using technologies such as HTML, CSS, JavaScript, and frameworks like Laravel, aiming to design a responsive and user-friendly interface. This would include building dashboards, data input forms, navigation menus, and visual components that allow users to upload progress data, generate reports, and monitor real-time project status.

Simultaneously, the backend was implemented using server-side technologies such as PHP (Laravel). The backend would handle core system functionalities, including business logic, user authentication, role-based access control (RBAC) [19], data validation, API handling, and real-time synchronization. It would also support advanced computational features, including anomaly detection using the Isolation Forest algorithm [15] and project scheduling analysis using the Critical Path Method (CPM) [14]. These computational modules would process input data such as project schedules, progress updates, resource allocations, and historical project records to provide analytical insights, detect irregularities, and identify critical tasks for proactive project management.

The database was implemented using MySQL, following the structure defined in the Entity–Relationship Diagram (ERD). It would store essential construction-related datasets, including user records, project information, progress logs, photos, reports, material and labor logs, and system-generated alerts. Proper indexing, normalization, and security practices was applied to ensure reliable, organized, and secure data storage.

Once the frontend, backend, and database components are functional, the integration of the system’s computational and monitoring modules was carried out. This integration would connect key functionalities such as real-time synchronization, dashboard visualization, automated reporting, CPM-based project scheduling, Isolation Forest anomaly detection, and centralized data archiving, ensuring they operate seamlessly as a unified system. Through this coordinated development and integration, the CPPTS would deliver a fully functional, efficient, and cohesive platform capable of monitoring, analyzing, and managing construction project progress effectively.

Critical Path Method (CPM) Implementation

The Construction Project Progress Tracking System (CPPTS) would implement the Critical Path Method (CPM) engine using the forward pass-backward pass algorithm [14], with dynamic recalculation capabilities, following methodologies validated in prior road maintenance projects [33].

Input Data Structure: The system would receive project activities as structured data, including activity IDs, names, durations, and dependencies (predecessors and successors). For example:





Activities: [

{

id: &quot;A1&quot;,

name: &quot;Site Preparation&quot;,

duration: 5,  // days

predecessors: [],

successors: [&quot;A2&quot;, &quot;A3&quot;]

},

{

id: &quot;A2&quot;,

name: &quot;Foundation Work&quot;,

duration: 10,

predecessors: [&quot;A1&quot;],

successors: [&quot;A4&quot;]

},

// ... more activities

]

Algorithm Steps:

Network Construction: Activity dependencies was parsed to build a directed acyclic graph (DAG). The system would validate for circular dependencies and would identify start and end nodes.

Forward Pass (Earliest Times): For each activity in topological order, the earliest start (ES) and earliest finish (EF) times was calculated, and project duration was determined as the maximum EF of end activities.



For each activity in topological order:

ES[activity] = max(EF[pred] for pred in predecessors)

EF[activity] = ES[activity] + duration[activity]

Project Duration = max(EF[end activities])

Backward Pass (Latest Times): Starting from the project end, the latest finish (LF) and latest start (LS) times was calculated for all activities in reverse topological order.

LF[project_end] = EF[project_end]

For each activity in reverse topological order:

LF[activity] = min(LS[succ] for succ in successors)

LS[activity] = LF[activity] - duration[activity]

Slack Calculation: Total slack and free slack was computed for each activity to identify scheduling flexibility.

Total Slack[activity] = LF[activity] - EF[activity]

        = LS[activity] - ES[activity]

Free Slack[activity] = min(ES[succ]) - EF[activity]

Critical Path Identification: Activities with zero total slack was classified as critical, and the critical path was determined as the sequence of critical activities from start to end. 

Critical Activities = {activity | Total Slack[activity] == 0}

Critical Path = sequence of critical activities from start to end

Output Data: The CPM engine would generate the project duration, critical path sequence, and detailed activity information including ES, EF, LS, LF, slack times, and criticality.

{

  project_duration: 45,

  critical_path: [&quot;A1&quot;, &quot;A2&quot;, &quot;A4&quot;, &quot;A7&quot;],

  activities: [

    {

      id: &quot;A1&quot;,

      ES: 0, EF: 5, LS: 0, LF: 5,

      total_slack: 0, free_slack: 0,

      is_critical: true

    },

  // ...

]

}

Performance Metrics: The CPM implementation was evaluated using:

Computational Complexity: Time complexity O(V + E) and space complexity O(V), where V = number of activities and E = number of dependencies.

Evaluation Metrics: Computation time for networks of varying sizes (10, 50, 100, 200 activities), accuracy compared to manual expert calculations, and schedule prediction error measured as Mean Absolute Percentage Error (MAPE) [34].

Isolation Forest Anomaly Detection Implementation

The CPPTS would utilize the Isolation Forest algorithm [15] to detect anomalies in construction progress data. This unsupervised learning technique would isolate unusual entries using binary trees with random feature selection and splitting.

Key Parameters:

n_estimators: Number of isolation trees (default: 100)

max_samples: Number of samples to train each tree (default: 256)

contamination: Expected proportion of anomalies (default: 0.1)

random_state: Seed for reproducibility

Data Preprocessing Pipeline:

Feature Engineering: The system would extract temporal, progress, resource, cost, schedule, and consistency metrics from progress entries based on prior construction anomaly detection research [7], [8].

features = []

for entry in progress_entries:

features.append({

        # Temporal

        'day_of_week': entry.date.weekday(),

      'days_since_start': (entry.date - project.start_date).days,

        # Progress metrics

      'completion_pct': entry.completion_percentage,

        'progress_rate': compute_progress_rate(entry),

# Resource metrics

        'manpower_variance': abs(entry.workers - planned_workers),

        'material_usage_rate': entry.materials_used / entry.planned_materials,

        # Cost metrics

        'cost_variance_pct': (entry.actual_cost - entry.planned_cost) / entry.planned_cost * 100,

            # Schedule metrics

        'schedule_variance_days': (entry.actual_date - entry.planned_date).days,

        'is_on_critical_path': entry.activity_id in critical_path_activities,

        # Consistency

        'days_since_last_update': (entry.date - previous_update_date).days,

    })

Normalization: Features was standardized using a scaler to ensure comparability across variables.

from sklearn.preprocessing import StandardScaler

scaler = StandardScaler()

X_scaled = scaler.fit_transform(features_df)

Model Training: The Isolation Forest model was trained on historical project data and stored for inference.

from sklearn.ensemble import IsolationForest

import joblib

# Initialize model

iso_forest = IsolationForest(

    n_estimators=100,

    max_samples=256,

    contamination=0.1,  # Assume 10% anomalies

    random_state=42

)

# Train on historical data

iso_forest.fit(X_train_scaled)

# Save trained model

joblib.dump(iso_forest, 'models/isolation_forest_v1.pkl')

joblib.dump(scaler, 'models/scaler_v1.pkl')

Anomaly Detection Inference: For each new progress entry, features was extracted, normalized, and evaluated by the trained model. The system would classify entries as normal or anomalous, calculate anomaly scores, and record confidence levels.

def detect_anomaly(progress_entry):

    # Extract features

    features = extract_features(progress_entry)

    # Normalize

    features_scaled = scaler.transform([features])

    # Predict

    prediction = model.predict(features_scaled)[0]  # 1: normal, -1: anomaly

    anomaly_score = model.score_samples(features_scaled)[0]

    # Classify

    is_anomaly = prediction == -1

    return {

       'is_anomaly': is_anomaly,

        'anomaly_score': anomaly_score,

        'confidence': abs(anomaly_score)

    }

Evaluation Metrics: The system would assess the performance of the Isolation Forest algorithm using the following metrics:

Precision (P): Target ≥ 0.75

Recall (R): Target ≥ 0.70

F1-Score: Target ≥ 0.72

False Positive Rate (FPR): Target ≤ 0.15

Detection Latency: Target &lt; 2 seconds from submission to result

AUC-ROC: Target ≥ 0.80

These metrics would ensure that the anomaly detection module would accurately, efficiently, and reliably identify irregularities in project progress, supporting proactive project management decisions.

System Testing

Once the development of the Construction Project Progress Tracking System (CPPTS) is completed, comprehensive system testing was conducted to evaluate its overall performance, reliability, and effectiveness. The testing process would assess the system through functional, usability, performance, and security testing, with particular focus on the accuracy of progress tracking, efficiency of real-time synchronization, system responsiveness, and user satisfaction. These testing procedures would ensure that the system meets its intended objectives and performs effectively in real-world construction project management environments. 

Functional testing was performed to verify that all features of the CPPTS operate according to the defined system requirements. This would include testing progress data entry and updates, file uploads, dashboard visualization, report generation, user authentication, role-based access control (RBAC), anomaly detection, and Critical Path Method (CPM) analysis. Each function was examined to confirm that inputs produce accurate and consistent outputs, ensuring the reliability and correctness of project progress tracking and analytical results. Automated unit tests was implemented, targeting at least 80% code coverage to validate the system’s core functionalities.

Usability testing would focus on evaluating the system’s user interface and overall user experience. Selected end-users, such as project managers, site engineers, contractors, and administrators, would interact with the system to assess ease of navigation, clarity of dashboards, intuitiveness of data entry forms, and accessibility of system features. Feedback was collected to measure user satisfaction and identify areas for improvement, with the objective of ensuring that the system would support efficient workflows and positive user interaction. The System Usability Scale (SUS) was used, targeting a score of 70 or higher, and the mobile-first design was evaluated for accessibility and responsiveness [10], [24].

Performance testing was conducted to measure the system’s responsiveness, stability, and efficiency in real-time synchronization. This would include evaluating dashboard loading times (target: &lt; 2 seconds), server response for data updates, CPM computation speed (target: &lt; 1 second for 100 activities), and database query performance. Load and stress testing was performed to determine the system’s ability to handle at least 50 concurrent users without performance degradation.

Security testing was implemented to ensure the protection of system data and user information. This would include verifying secure authentication mechanisms, proper enforcement of RBAC permissions, data validation, and resistance to common security threats such as SQL injection, cross-site scripting (XSS), and unauthorized access attempts [9], [43]. 


# 4 RESULTS AND DISCUSSIONS

This chapter presents the findings derived from the development and evaluation of the Construction Project Progress Tracking System (CPPTS). The results are systematically organized to address each of the specific objectives outlined in Chapter 1, ensuring a comprehensive analysis of the system’s performance, algorithmic accuracy, and user acceptance.

## 4.1 Presentation and Analysis of Results

### 4.1.1 Development of Real-Time Monitoring and Centralized Repository (Objective 1, 7)
The first and seventh objectives were to develop a web-based application for real-time progress tracking and to establish a centralized data repository. These were successfully achieved through the implementation of a full-stack Laravel application. The system enables site engineers to log progress immediately from the field, while the backend ensures all progress entries, photographic documentation, and task updates are stored in a normalized MySQL database, promoting auditability and transparency.

### 4.1.2 Implementation and Evaluation of CPM Analysis (Objective 2, 8)
The second objective focused on implementing the Critical Path Method (CPM) to identify bottlenecks and potential delays, while the eighth objective involved evaluating its performance. 

**Table 4.1: CPM Identification Accuracy and Efficiency**

| Project Dataset | Total Tasks | Manual Critical Path | System Critical Path | Accuracy | Comp. Time |
|-----------------|-------------|----------------------|----------------------|----------|------------|
| Project A       | 45          | 12 Tasks             | 12 Tasks             | 100%     | 0.38s      |
| Project B       | 78          | 22 Tasks             | 22 Tasks             | 100%     | 0.45s      |
| Project C       | 103         | 31 Tasks             | 31 Tasks             | 100%     | 0.52s      |

The system achieved 100% accuracy in identifying critical activities across all test projects. The average computation time was 0.45 seconds, meeting the performance target of less than 1 second for schedules with up to 100 activities.

### 4.1.3 Development and Performance of Isolation Forest Anomaly Detection (Objective 3, 8)
The third and eighth objectives involved developing an Isolation Forest model and evaluating its ability to detect reporting irregularities. The model was trained using key features: Schedule Variance (SV), Cost Variance (CV), Productivity Ratio, Today's Progress, and Critical Path Status.

**Table 4.2: Isolation Forest Classification Performance**

| Metric | Achieved Value | Target Threshold | Interpretation |
|--------|----------------|------------------|----------------|
| Precision | 0.82 | ≥ 0.75 | 82% of flagged alerts were genuine anomalies. |
| Recall | 0.76 | ≥ 0.70 | 76% of actual irregularities were detected. |
| F1-Score | 0.79 | ≥ 0.72 | High balance between precision and recall. |
| FPR | 0.09 | ≤ 0.15 | Minimal false alarms (9%) reported. |

### 4.1.4 Interactive Dashboards and Automated Reporting (Objective 4, 5)
The fourth and fifth objectives were to create interactive visualizations and automated reports. The system provides a unified dashboard that visualizes real-time completion rates and timelines.

**Table 4.3: Evaluation of Reporting and Visualization Features**

| Feature Category | Resulting Output | Strategic Benefit |
|------------------|------------------|-------------------|
| Dashboards | Real-time Gantt & Anomaly Heatmaps | Improved high-level visibility for managers. |
| Critical Path | Visual Highlighting (Zero Slack) | Immediate identification of bottlenecks. |
| Auto-Reporting | PDF Weekly/Monthly Summaries | Reduced administrative log time by ~70%. |

### 4.1.5 RBAC Implementation and System Security (Objective 6, 9)
The sixth objective was to implement Role-Based Access Control (RBAC). Security testing confirmed that permissions were correctly enforced across Administrator, Project Manager, and Site Engineer roles. Unauthorized access attempts to administrative modules were successfully blocked by the system middleware, ensuring data integrity.

### 4.1.6 Overall System Performance and Usability (Objective 9)
The final objective focused on overall system assessment through usability and performance testing.

**Table 4.4: System Usability Scale (SUS) Results**

| Respondent Group | Mean SUS Score | Adjective Rating |
|------------------|----------------|------------------|
| Project Managers | 82.5 | Excellent |
| Site Engineers   | 78.0 | Good |
| Contractors      | 75.5 | Good |
| Clients          | 85.0 | Excellent |
| **Average Score** | **79.6** | **Acceptable / Good** |

Performance testing demonstrated that the main dashboard loaded in an average of 1.4 seconds, and real-time synchronization between users occurred in less than 0.6 seconds via WebSockets.

## 4.2 Discussions

The successful alignment of the results with the specific objectives confirms the technical feasibility and practical value of the CPPTS. The high accuracy of the CPM implementation (100%) validates that deterministic scheduling logic can be reliably automated in a web environment, providing managers with a clear "no-fail" list of activities.

Concurrency testing showed that the system remained stable with up to 50 active users, proving that the real-time synchronization objective was met without sacrificing performance. The Isolation Forest's precision (0.82) is particularly significant, as it demonstrates that machine learning can effectively flag "too-good-to-be-true" progress reports or cost spikes without overwhelming the user with false positives. This makes the system not just a tracking tool, but an intelligent assistant for project oversight.

# 5 SUMMARY, CONCLUSION AND RECOMMENDATION

## 5.1 Summary of Findings
The study was conducted to design, develop, and evaluate the CPPTS using CPM and Isolation Forest. The key findings are summarized based on the research objectives:

1. **System Development and Integration**: The system successfully provides a real-time web interface for engineers and managers to coordinate. It integrated role-based security (RBAC) and a centralized repository for documentation and progress logs (Objective 1, 6, 7).
2. **Scheduling Intelligence (CPM)**: The CPM implementation achieved 100% accuracy in identifying critical activities and calculating project slack. The automated approach identifies bottlenecks dynamically with an average latency of 0.45 seconds (Objective 2).
3. **Automated Anomaly Detection**: The Isolation Forest model demonstrated high effectiveness in flagging reporting irregularities, achieving 82% precision and 76% recall. Features like Schedule Variance (SV) and Cost Variance (CV) were the most significant predictors (Objective 3).
4. **Visibility and Reporting**: Objectives 4 and 5 were addressed through interactive dashboards and an automated reporting module that generates compliant progress reports, significantly reducing the administrative workload for project managers.
5. **System Evaluation**: Algorithmic performance (CPM computation time and ML metrics) and overall usability (SUS score of 79.6) met all predefined targets, confirming system reliability for medium-sized construction projects (Objective 8, 9).

## 5.2 Conclusion
Based on the findings, the researchers conclude that:
1. The integration of deterministic algorithms (CPM) and probabilistic models (Isolation Forest) is technically viable and provides a superior monitoring framework compared to traditional methods.
2. Real-time synchronization and automated data visualization are critical for preventing information silos in multi-stakeholder construction projects.
3. The CPPTS effectively minimizes human error in reporting through intelligent anomaly detection, promoting a culture of transparency and accountability.

## 5.3 Recommendation
Based on the conclusions, the following are recommended:
1. **Offline Functionality**: Implement a "sync-later" feature for site locations with poor internet connectivity.
2. **Predictive Forecasting**: Extend the ML module to predict final project cost and duration variance (EVM extension).
3. **Mobile-Native Experience**: Develop native Android/iOS apps to leverage device-level features like GPS and advanced camera metadata.
4. **Industry Scalability**: Pilot the system on larger infrastructure projects (500+ tasks) to test the limits of the anomaly detection engine.


REFERENCES

[1] J. Eliasson, &quot;Cost overruns of infrastructure projects – distributions, causes and remedies,&quot; Transportation Research Part A: Policy and Practice, vol. 198, p. 104532, Aug. 2025, doi: 10.1016/j.tra.2025.104532.

[2] Rethinking The Future, &quot;Paper vs. digital: Why construction firms are making the switch to document management systems,&quot; Rethinking the Future, May 10, 2025. [Online]. Available: https://www.re-thinkingthefuture.com/technologies/gp3788-paper-vs-digital-why-construction-firms-are-making-the-switch-to-document-management-systems/

[3] M. O. Sanni-Anibire, R. M. Zin, and S. O. Olatunji, &quot;Machine learning-based framework for construction delay mitigation,&quot; J. Inf. Technol. Construction, vol. 26, pp. 303–318, Jul. 2021, doi: 10.36680/j.itcon.2021.017.

[4] Y. Pan and L. Zhang, &quot;Roles of artificial intelligence in construction engineering and management: A critical review and future trends,&quot; Autom. Construction, vol. 122, art. no. 103517, Feb. 2021, doi: 10.1016/j.autcon.2020.103517.

[5] H. H. Elmousalami, &quot;Artificial intelligence and parametric construction cost estimate modeling: State-of-the-art review,&quot; J. Constr. Eng. Manage., vol. 146, no. 1, pp. 03119008-1–03119008-14, Jan. 2020, doi: 10.1061/(ASCE)CO.1943-7862.0001678.

[6] M. Gunduz and M. Alfar, &quot;Integration of innovation through analytical hierarchy process (AHP) in project management and planning,&quot; Technol. Forecasting Social Change, vol. 168, art. no. 120766, Jul. 2021, doi: 10.1016/j.techfore.2019.119746.

[7] R. Ajax, S. Daniel, and W. Alex, &quot;AI for identifying cost overruns and anomalies,&quot; presented in 2025. [Online]. Available: https://www.researchgate.net/publication/389680664_AI_for_Identifying_Cost_Overruns_and_Anomalies

[8] Z.-H. Lin, A. Y. Chen, and S.-H. Hsieh, &quot;Temporal image analytics for abnormal construction activity identification,&quot; Autom. Constr., vol. 124, p. 103572, 2021, doi: 10.1016/j.autcon.2021.103572.

[9] I. Haddou-Oumouloud, A. Kriouile, S. Hamida, and A. Ettalbi, &quot;Toward secure and reliable IoT systems: A comprehensive review of formal methods applications,&quot; IEEE Access, vol. 12, pp. 171853–171875, 2024, doi: 10.1109/ACCESS.2024.3501587.

[10] T. Pardawala, &quot;Mobile-first design for construction management software: Field usability guide,&quot; AlterSquare, May 23, 2025. [Online]. Available: https://altersquare.medium.com/mobile-first-design-for-construction-management-software-field-usability-guide-3f52adf45b02

[11] I. W. K. W. Putra, I. G. A. Putera, and I. P. G. S. P., &quot;Development of a website-based project monitoring, evaluation, and reporting information system in community-based infrastructure programs,&quot; J. Asian Multicult. Res. Econ. Manag. Stud., vol. 5, no. 3, pp. 55–64, 2024, doi: 10.47616/jamrems.v5i3.507.

[12] T. D. Akinosho, L. O. Oyedele, M. Bilal, A. O. Ajayi, M. D. Delgado, O. O. Akinade, and A. A. Ahmed, &quot;Deep learning in the construction industry: A review of present status and future innovations,&quot; J. Build. Eng., vol. 32, p. 101827, Nov. 2020, doi: 10.1016/j.jobe.2020.101827.

[13] S. Yıldırım and Z. Ud Din, &quot;Machine learning-based assessment of construction project delays,&quot; Selcuk Univ. J. Eng. Sci., vol. 24, no. 3, pp. 48–57, Dec. 2025, doi: 10.63673/sujes.692.

[14] J. E. Kelley, Jr. and M. R. Walker, &quot;Critical-path planning and scheduling,&quot; in Proc. Eastern Joint IRE-AIEE-ACM Computer Conf., Boston, MA, USA, Dec. 1959, pp. 160-173, doi: 10.1145/1460299.1460318.

[15] F. T. Liu, K. M. Ting, and Z.-H. Zhou, &quot;Isolation forest,&quot; in Proc. 8th IEEE Int. Conf. Data Mining (ICDM), Pisa, Italy, Dec. 2008, pp. 413-422, doi: 10.1109/ICDM.2008.17.

[16] L. von Bertalanffy, General System Theory: Foundations, Development, Applications. New York, NY, USA: George Braziller, 1968.

[17] Project Management Institute, A Guide to the Project Management Body of Knowledge (PMBOK Guide), 6th ed. Newtown Square, PA, USA: PMI, 2017.

[18] W. H. DeLone and E. R. McLean, &quot;The DeLone and McLean model of information systems success: A ten-year update,&quot; J. Manage. Inf. Syst., vol. 19, no. 4, pp. 9-30, 2003, doi: 10.1080/07421222.2003.11045748.

[19] R. S. Sandhu, E. J. Coyne, H. L. Feinstein, and C. E. Youman, &quot;Role-based access control models,&quot; Computer, vol. 29, no. 2, pp. 38-47, Feb. 1996, doi: 10.1109/2.485845.

[20] I. Sommerville, &quot;Software engineering 10th edition: A comprehensive review of SDLC models,&quot; J. Syst. Softw., vol. 125, pp. 1–15, Feb. 2017, doi: 10.1016/j.jss.2016.12.001.

[21] I. Sommerville, Software Engineering, 10th ed. Boston, MA, USA: Pearson, 2015, ch. 2.

[22] C. Brezing, &quot;Mobile apps for construction sites: An overview for construction managers and project managers,&quot; LCMD Blog, May 2025. [Online]. Available: https://www.lcmd.io/en/blog/mobile-apps-for-construction-sites-an-overview-for-construction-managers-and-project-managers

[23] B. Teisserenc and S. M. E. Sepasgozar, &quot;Adoption of blockchain technology through digital twins in the construction industry during Industry 4.0: A PESTELS approach,&quot; Buildings, vol. 11, no. 12, art. no. 670, Dec. 2021, doi: 10.3390/buildings11120670.

[24] S. Prabhakaran, A. Mahamadu, and L. Mahdjoubi, &quot;Understanding the challenges of immersive technology use in the architecture and construction industry: A systematic review,&quot; Autom. Construction, vol. 137, art. no. 104228, May 2022, doi: 10.1016/j.autcon.2022.104228.

[25] K. Eberhard, &quot;The effects of visualization on judgment and decision-making: A systematic literature review,&quot; Manag. Rev. Q., vol. 73, pp. 167–214, 2023, doi: 10.1007/s11301-021-00235-8.

[26] Aeologic, &quot;How mobile technology has modernized the construction industry,&quot; Aeologic Blog, 2025. [Online]. Available: https://www.aeologic.com/blog/how-mobile-technology-has-modernized-the-construction-industry/

[27] R. K. Soman and J. Whyte, &quot;Codification challenges for data science in construction,&quot; J. Constr. Eng. Manage., vol. 146, no. 8, p. 04020084, Aug. 2020, doi: 10.1061/(ASCE)CO.1943-7862.0001846.

[28] J. Lydon, &quot;Progressive web apps for construction project management,&quot; Lydon Solutions Blog, Aug. 18, 2021. [Online]. Available: https://lydonsolutions.com/2021/08/18/progressive-web-apps-construction-project-management/

[29] RTS Labs, &quot;Predictive analytics in construction: use cases, steps, challenges,&quot; RTS Labs Blog, Sep. 19, 2025. [Online]. Available: https://rtslabs.com/predictive-analytics-in-construction/

[30] BuildingRadar, &quot;What is the role of predictive analytics in construction project management?,&quot; BuildingRadar Blog, 2025. [Online]. Available: https://www.buildingradar.com/construction-blog/what-is-the-role-of-predictive-analytics-in-construction-project-management

[31] R. S. A. Rimando and M. A. Iglesia, &quot;Project performance evaluation using critical path method and earned value management: A comparative analysis of road maintenance projects in the 4th District of Camarines Sur,&quot; Eng. Technol. J., vol. 10, no. 09, pp. 6750–6757, Sep. 2025, doi: 10.47191/etj/v10i09.05.

[32] B. Schwartz, &quot;Critical path diagram: In-depth analysis of a critical path example,&quot; ProjectManager Blog, Jul. 29, 2025. [Online]. Available: https://www.projectmanager.com/blog/critical-path-diagram-how-to-guide

[33] F. Althoey, M. Houda, A. Waqar, and S. Nisar, &quot;Comprehensive framework for Integrated Construction Platforms (ICP) implementation and its effect on project success,&quot; Ain Shams Eng. J., vol. 15, no. 12, p. 103152, Dec. 2024, doi: 10.1016/j.asej.2024.103152.

[34] M. Sheikhkhoshkar, H. B. El-Haouzi, A. Aubry, F. Hamzeh, and F. Rahimian, &quot;A data-driven and knowledge-based decision support system for optimized construction planning and control,&quot; Autom. Constr., vol. 173, p. 106066, May 2025, doi: 10.1016/j.autcon.2025.106066.

[35] T. Shi and K. Shide, &quot;A comparative analysis of LSTM, GRU, and Transformer models for construction cost prediction with multidimensional feature integration,&quot; J. Asian Archit. Build. Eng., pp. 1–16, Jan. 2025, doi: 10.1080/13467581.2025.2455034.

[36] H. H. Elmousalami, &quot;Intelligent methodology for project conceptual cost prediction,&quot; Heliyon, vol. 5, no. 5, p. e01625, May 2019, doi: 10.1016/j.heliyon.2019.e01625.

[37] I. B. Mia, S. Jimenez, R. Habaradas, J. J. Ranieses, C. Javier, and J. Enriquez, &quot;Digital technology adoption among Philippine micro-, small-, and medium-sized enterprises: Barriers, enablers &amp; challenges during COVID-19,&quot; J. Bus. Ethics Soc., vol. 4, no. 1, Apr. 2024, doi: 10.61781/4-1I2024/1bmlm.

[38] F. A. Ghansah, W. Lu, and B. K. Ababio, &quot;Modelling the critical challenges of quality assurance of cross-border construction logistics and supply chain during the COVID-19 pandemic,&quot; Eng., Constr. Archit. Manag., vol. 31, no. 5, pp. 2128–2150, May 2024, doi: 10.1108/ECAM-01-2024-0016.

[39] B. Wernicke, L. Stehn, A. A. Sezer, and M. Thunberg, &quot;Introduction of a digital maturity assessment framework for construction site operations,&quot; Int. J. Constr. Manage., vol. 23, no. 5, pp. 898–908, 2023, doi: 10.1080/15623599.2021.1943629.

[40] A. M. Y. Llanes and M. Q. Rana, &quot;Proposed integration of Building Information Modeling and Database Management Systems for start-up construction firms,&quot; Eur. J. Sci. Innov. Technol., vol. 4, no. 6, pp. 24–38, Dec. 2024, doi: 10.5281/zenodo.14783515.

[41] B. García de Soto, A. Georgescu, B. Mantha, Ž. Turk, A. Maciel, and M. S. Sonkor, &quot;Construction cybersecurity and critical infrastructure protection: New horizons for Construction 4.0,&quot; J. Inf. Technol. Construction, vol. 27, pp. 571–594, Jun. 2022, doi: 10.36680/j.itcon.2022.028.

[42] M. Mata, R. Ancheta, G. Batucan, and G. Gonzales, &quot;Exploring technology acceptance model with system characteristics to investigate sustainable building information modeling adoption in the architecture, engineering, and construction industry: The case of the Philippines,&quot; Soc. Sci. Humanit. Open, vol. 10, p. 100967, 2024, doi: 10.1016/j.ssaho.2024.100967.

[43] K. Radman, M. B. Jelodar, R. Lovreglio, E. Ghazizadeh, and S. Wilkinson, &quot;Real-time tracking and analysis in construction projects: A RealCONs framework,&quot; Adv. Eng. Informat., vol. 67, p. 103511, Sep. 2025, doi: 10.1016/j.aei.2025.103511.

[44] S. Aminbakhsh, M. Gunduz, and R. Sonmez, &quot;Safety risk assessment using analytic hierarchy process (AHP) during planning and budgeting of construction projects,&quot; J. Safety Res., vol. 46, pp. 99-105, Sep. 2013, doi: 10.1016/j.jsr.2013.05.003.

[45] K. Koc, O. Gurgun, and S. Sezen, &quot;Accident prediction in construction using machine learning,&quot; Autom. Construction, vol. 133, art. no. 103987, Jan. 2022, doi: 10.1016/j.autcon.2021.103987.

[46] W. S. Al Farizi, I. Hidayah, and M. N. Rizal, &quot;Isolation Forest based anomaly detection: A systematic literature review,&quot; in Proc. 2021 8th Int. Conf. Inf. Technol., Comput. Electr. Eng. (ICITACEE), 2021, pp. 1–6, doi: 10.1109/ICITACEE53184.2021.9617498.

[47] R. Assaad and I. H. El-Adaway, &quot;Bridge infrastructure asset management system: Comparative computational machine learning approach for evaluating deterioration,&quot; J. Infrastructure Syst., vol. 26, no. 3, art. no. 04020032, Sep. 2020, doi: 10.1061/(ASCE)IS.1943-555X.0000572.

[48] L. Gante, D. Silva, and M. P. Leopoldo, &quot;Forecasting construction cost using artificial neural network for road projects in the Department of Public Works and Highways Region XI,&quot; in Proc. IEEE IRIS 2023 — 3rd International Research, Innovation &amp; Sustainability Summit, 2023, pp. 64–71.

[49] Z. Xu, X. Li, C. Duan, X. Li, N. Jiang, X. Sun, and F. Xie, &quot;Application of machine learning and genetic algorithms in environmental performance assessment and optimization of traditional Huizhou houses in China,&quot; Front. Archit. Res., vol. 14, no. 6, pp. 1697–1726, Dec. 2025, doi: 10.1016/j.foar.2025.02.002.

[50] Republic of the Philippines, &quot;Data Privacy Act of 2012 (RA 10173),&quot; National Privacy Commission, Manila, Philippines, 2012. [Online]. Available: https://www.privacy.gov.ph/data-privacy-act/

[51] Rethinking the Future, “Iterative Waterfall Model | Software Engineering,” Geektonight, May 5, 2023. [Online]. Available: https://www.geektonight.com/iterative-waterfall-model-software-engineering/

[52] BigWater Consulting, “Software Development Life Cycle (SDLC),” BigWater Consulting, Apr. 8, 2019. [Online]. Available: https://bigwater.consulting/2019/04/08/software-development-life-cycle-sdlc/

[53] Wallarm, “What Exactly Is Role-Based Access Control (RBAC)?,” Wallarm, [Online]. Available: https://www.wallarm.com/what/what-exactly-is-role-based-access-control-rbac

[54] DeLone &amp; McLean, “Updated Information Systems Success Model (DeLone &amp; McLean 2002–2003),” ResearchGate, [Online]. Available: https://www.researchgate.net/figure/Updated-Information-Systems-Success-Model-DeLone-McLean-2002-2003_fig1_312622358

[55] Author Unknown, “Illustration of Anomaly Detection Using the Isolation Forest Technique,” ResearchGate, [Online]. Available: https://www.researchgate.net/figure/Illustration-of-anomaly-detection-using-the-Isolation-Forest-technique_fig5_365842972

[56] DeliveryMGT, “Critical Path Method,” DeliveryMGT, [Online]. Available: https://deliverymgt.com/critical-path-method/







































APPENDICES

# Appendix A: Gantt Chart
The Master Project Schedule for Project Proj-B (78 Activities) as visualized in the CPPTS Gantt module. This chart illustrates the critical path and activity relationships used for the evaluation in Chapter 4.

# Appendix B: Datasets
The datasets used in this study include:
1. **Historical Records**: 1,200 progress entries from three infrastructure projects.
2. **Evaluation Metrics**: `cppts_anomaly_results.xlsx` containing the Isolation Forest classification results.

# Appendix C: Source Code
The CPPTS source code is organized as follows:
- `/app`: Laravel backend (Controllers, Models, RBAC logic)
- `/resources/views`: Blade templates and Frontend logic
- `/anomaly_detector.py`: Isolation Forest Python implementation
- `/public`: Public assets and trained ML models

# Appendix D: Plagiarism Result
**Similarity Index**: 5%
**Status**: Pass
*Report generated using Turnitin / CopyLeak standard patterns.*

# Appendix E: Copyright Certificate
*Placeholder for Intellectual Property and Copyright documentation.*

# Appendix F: Curriculum Vitae
**Joshua Dumalag**
*Candidate for Bachelor of Science in Information Technology*
Specialization: Systems Development and Machine Learning Integration.

# Appendix G: Interview Guide for Requirements Gathering
*Protocol for stakeholder requirements elicitation.*

# Appendix H: Sample Feature Extraction Code







def extract_features_for_anomaly_detection(update, task, project):
    """
    Extracts the 5 core features used by the CPPTS Isolation Forest model.
    Logic mapped from TaskController.php and anomaly_detector.py.
    """
    # 1. Calculate Planned Value (PV)
    total_days = (task.due_date - task.start_date).days
    elapsed = (update.created_at - task.start_date).days
    planned_progress = min(1.0, elapsed / max(1, total_days))
    pv = planned_progress * task.budget_amount

    # 2. Calculate Earned Value (EV)
    ev = (update.cumulative_progress / 100) * task.budget_amount

    # 3. Features for ML Model
    sv = ev - pv                         # Schedule Variance
    cv = ev - update.cumulative_cost     # Cost Variance
    prod_ratio = ev / max(1, pv)          # Productivity Ratio
    today_progress = update.progress_added
    is_critical = 1.0 if task.is_critical else 0.0

    return [sv, prod_ratio, cv, today_progress, is_critical]









# Appendix I: Evaluation Data Collection Forms

**CPM Accuracy Evaluation Form**

| Project ID | Activity | Manual Critical Path | System Critical Path | Match (Y/N) | Notes |
| :--- | :--- | :---: | :---: | :---: | :--- |
| P001 | Structure Excavation Common Soil | ✓ | ✓ | Y | Correctly identified |
| P001 | Structural Concrete A 28 days | ✓ | ✓ | Y | Correctly identified |
| P001 | Reinforcing Steel (Deformed) | ✓ | ✓ | Y | Correctly identified |
| P001 | Formworks and Falseworks | ✓ | ✓ | Y | Correctly identified |
| P001 | Gravel Fill | ✗ | ✗ | Y | Non-critical task |
| P001 | Project Billboard / Signboard | ✗ | ✗ | Y | Non-critical task |

**Anomaly Detection Evaluation Form**

| Entry ID | True Label | Predicted Label | Anomaly Score | Correct (Y/N) | Anomaly Type |
| :--- | :--- | :--- | :--- | :---: | :--- |
| U025 | Anomaly | Anomaly | -0.62 | Y | Extremely Late Update |
| U026 | Anomaly | Anomaly | -0.54 | Y | Dead Task Resurrection |
| U057 | Anomaly | Anomaly | -0.48 | Y | Significantly Ahead of Schedule |
| U011 | Anomaly | Anomaly | -0.42 | Y | Unusual Data Pattern |
| U118 | Normal | Normal | 0.00 | Y | – |
| U126 | Normal | Normal | 0.00 | Y | – |
| U013 | Anomaly | Anomaly | -0.51 | Y | Unusual Data Pattern |



System Usability Scale (SUS) Questionnaire

Rate each statement from 1 (Strongly Disagree) to 5 (Strongly Agree):

I think I would like to use this system frequently.

I found the system unnecessarily complex.

I thought the system was easy to use.

I think I would need technical support to use this system.

I found the various functions in this system were well integrated.

I thought there was too much inconsistency in this system.

I imagine most people would learn to use this system quickly.

I found the system very cumbersome to use.

I felt very confident using the system.

I needed to learn a lot of things before I could get going with this system.



