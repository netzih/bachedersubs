<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/Auth.php';

$auth = new Auth();
$auth->requireAdmin();

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bay Area Cheder</title>
    <link rel="icon" type="image/jpeg" href="../assets/images/favicon.jpg">
    <link rel="apple-touch-icon" href="../assets/images/favicon.jpg">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <img src="../assets/images/logo.jpeg" alt="Bay Area Cheder Logo" class="logo">
                <span class="badge badge-admin">Admin</span>
            </div>
            <div class="nav-menu">
                <span class="nav-user">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <button id="logoutBtn" class="btn btn-secondary">Logout</button>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Dashboard Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Owed</h3>
                <p class="stat-value" id="totalOwed">$0.00</p>
            </div>
            <div class="stat-card">
                <h3>Unpaid Entries</h3>
                <p class="stat-value" id="unpaidEntries">0</p>
            </div>
            <div class="stat-card">
                <h3>Total Hours (Unpaid)</h3>
                <p class="stat-value" id="unpaidHours">0</p>
            </div>
            <div class="stat-card">
                <h3>Active Substitutes</h3>
                <p class="stat-value" id="activeSubstitutes">0</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="timeEntries">Time Entries</button>
            <button class="tab-btn" data-tab="substitutes">Substitutes</button>
            <button class="tab-btn" data-tab="teachers">Teachers</button>
            <button class="tab-btn" data-tab="reports">Reports</button>
        </div>

        <!-- Time Entries Tab -->
        <div id="timeEntriesTab" class="tab-content active">
            <div class="section-header">
                <h2>Time Entries</h2>
                <button id="addTimeEntryBtn" class="btn btn-primary">Manually Log Hours</button>
            </div>
            <div class="section-header">
                <div class="filters">
                    <input type="date" id="filterStartDate" placeholder="Start Date">
                    <input type="date" id="filterEndDate" placeholder="End Date">
                    <select id="filterTeacher">
                        <option value="">All Teachers</option>
                    </select>
                    <select id="filterPaidStatus">
                        <option value="">All Statuses</option>
                        <option value="false">Unpaid</option>
                        <option value="true">Paid</option>
                    </select>
                    <button id="applyFilters" class="btn btn-primary">Apply Filters</button>
                    <button id="clearFilters" class="btn btn-secondary">Clear</button>
                </div>
            </div>

            <div class="table-container">
                <table id="timeEntriesTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Substitute</th>
                            <th>Teacher</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Hours</th>
                            <th>Rate</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="timeEntriesBody">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Substitutes Tab -->
        <div id="substitutesTab" class="tab-content">
            <div class="section-header">
                <h2>Substitutes Management</h2>
                <button id="addSubstituteBtn" class="btn btn-primary">Add Substitute</button>
            </div>

            <div class="table-container">
                <table id="substitutesTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Zelle Info</th>
                            <th>Hourly Rate</th>
                            <th>Total Owed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="substitutesBody">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Teachers Tab -->
        <div id="teachersTab" class="tab-content">
            <div class="section-header">
                <h2>Teachers Management</h2>
                <button id="addTeacherBtn" class="btn btn-primary">Add Teacher</button>
            </div>

            <div class="table-container">
                <table id="teachersTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Total Hours Used</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="teachersBody">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reports Tab -->
        <div id="reportsTab" class="tab-content">
            <div class="section-header">
                <h2>Reports</h2>
                <button id="emailSettingsBtn" class="btn btn-secondary">📧 Email Settings</button>
            </div>

            <div class="report-filters">
                <h3>Teacher Hours Report</h3>
                <div class="form-group">
                    <label>Date Range:</label>
                    <input type="date" id="reportStartDate">
                    <input type="date" id="reportEndDate">
                    <button id="generateReport" class="btn btn-primary">Generate Report</button>
                </div>
            </div>

            <div id="reportResults" class="report-results"></div>
        </div>
    </div>

    <!-- Add Teacher Modal -->
    <div id="addTeacherModal" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="addTeacherModal">&times;</span>
            <h3>Add Teacher</h3>
            <form id="addTeacherForm">
                <div class="form-group">
                    <label for="teacherName">Teacher Name</label>
                    <input type="text" id="teacherName" required>
                </div>
                <div class="form-error" id="addTeacherError"></div>
                <button type="submit" class="btn btn-primary">Add Teacher</button>
            </form>
        </div>
    </div>

    <!-- Edit Rate Modal -->
    <div id="editRateModal" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="editRateModal">&times;</span>
            <h3>Edit Hourly Rate</h3>
            <form id="editRateForm">
                <input type="hidden" id="editRateSubId">
                <div class="form-group">
                    <label for="editRateSubName">Substitute</label>
                    <input type="text" id="editRateSubName" readonly>
                </div>
                <div class="form-group">
                    <label for="editRateAmount">Hourly Rate ($)</label>
                    <input type="number" id="editRateAmount" step="0.01" min="0" required>
                </div>
                <div class="form-error" id="editRateError"></div>
                <button type="submit" class="btn btn-primary">Save Rate</button>
            </form>
        </div>
    </div>

    <!-- Add Substitute Modal -->
    <div id="addSubstituteModal" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="addSubstituteModal">&times;</span>
            <h3>Add Substitute</h3>
            <form id="addSubstituteForm">
                <div class="form-group">
                    <label for="substituteName">Full Name</label>
                    <input type="text" id="substituteName" required>
                </div>
                <div class="form-group">
                    <label for="substituteEmail">Email</label>
                    <input type="email" id="substituteEmail" required>
                </div>
                <div class="form-group">
                    <label for="substitutePassword">Password</label>
                    <input type="password" id="substitutePassword" required minlength="6">
                    <small>Minimum 6 characters</small>
                </div>
                <div class="form-group">
                    <label for="substituteZelle">Zelle Email or Phone</label>
                    <input type="text" id="substituteZelle">
                </div>
                <div class="form-group">
                    <label for="substituteRate">Hourly Rate ($)</label>
                    <input type="number" id="substituteRate" step="0.01" min="0" value="0.00" required>
                </div>
                <div class="form-error" id="addSubstituteError"></div>
                <button type="submit" class="btn btn-primary">Add Substitute</button>
            </form>
        </div>
    </div>

    <!-- Add Time Entry Modal (Admin) -->
    <div id="addTimeEntryModal" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="addTimeEntryModal">&times;</span>
            <h3>Manually Log Hours</h3>
            <form id="addTimeEntryForm">
                <div class="form-group">
                    <label for="entrySubstitute">Substitute</label>
                    <select id="entrySubstitute" required>
                        <option value="">-- Select Substitute --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="entryTeacher">Teacher</label>
                    <select id="entryTeacher" required>
                        <option value="">-- Select Teacher --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="entryDate">Date</label>
                    <input type="date" id="entryDate" required>
                </div>
                <div class="form-group">
                    <label for="entryStartTime">Start Time</label>
                    <input type="time" id="entryStartTime" value="08:00" required>
                </div>
                <div class="form-group">
                    <label for="entryEndTime">End Time</label>
                    <input type="time" id="entryEndTime" value="15:00" required>
                </div>
                <div class="form-group">
                    <label>Calculated Hours</label>
                    <div id="entryCalculatedHours" style="padding: 10px; background: #f0f9ff; border-radius: 6px; font-weight: 500; color: #0369a1;">
                        Select start and end times
                    </div>
                </div>
                <div class="form-group">
                    <label for="entryNotes">Notes (Optional)</label>
                    <textarea id="entryNotes" rows="3"></textarea>
                </div>
                <div class="form-error" id="addTimeEntryError"></div>
                <button type="submit" class="btn btn-primary">Log Hours</button>
            </form>
        </div>
    </div>

    <!-- Substitute Details Modal -->
    <div id="substituteDetailsModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close" data-modal="substituteDetailsModal">&times;</span>
            <h3 id="subDetailsName">Substitute Details</h3>

            <div class="details-section">
                <h4>Contact Information</h4>
                <p><strong>Email:</strong> <span id="subDetailsEmail">-</span></p>
                <p><strong>Zelle:</strong> <span id="subDetailsZelle">-</span></p>
                <p><strong>Hourly Rate:</strong> <span id="subDetailsRate">-</span></p>
            </div>

            <div class="details-section">
                <h4>Summary</h4>
                <div class="details-stats">
                    <div class="detail-stat">
                        <span class="label">Total Hours Worked:</span>
                        <span class="value" id="subDetailsTotalHours">0</span>
                    </div>
                    <div class="detail-stat">
                        <span class="label">Hours Unpaid:</span>
                        <span class="value" id="subDetailsUnpaidHours">0</span>
                    </div>
                    <div class="detail-stat">
                        <span class="label">Amount Owed:</span>
                        <span class="value" id="subDetailsOwed">$0.00</span>
                    </div>
                    <div class="detail-stat">
                        <span class="label">Total Paid:</span>
                        <span class="value" id="subDetailsPaid">$0.00</span>
                    </div>
                </div>
            </div>

            <div class="details-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="margin: 0;">Recent Time Entries</h4>
                    <button type="button" class="btn btn-success btn-sm" id="bulkMarkPaidBtn" onclick="bulkMarkPaidFromModal()" style="display: none;">
                        Mark Selected as Paid (<span id="selectedCount">0</span>)
                    </button>
                </div>
                <div class="table-container">
                    <table id="subDetailsEntriesTable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">
                                    <input type="checkbox" id="selectAllModalEntries" onchange="toggleSelectAllModalEntries(this)">
                                </th>
                                <th>Date</th>
                                <th>Teacher</th>
                                <th>Hours</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="subDetailsEntriesBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Time Entry Modal (Admin) -->
    <div id="editTimeEntryModal" class="modal">
        <div class="modal-content">
            <span class="close" data-modal="editTimeEntryModal">&times;</span>
            <h3>Edit Time Entry</h3>
            <form id="editTimeEntryForm">
                <input type="hidden" id="editEntryId">
                <div class="form-group">
                    <label for="editEntrySubstitute">Substitute</label>
                    <input type="text" id="editEntrySubstitute" readonly>
                </div>
                <div class="form-group">
                    <label for="editEntryTeacher">Teacher</label>
                    <select id="editEntryTeacher" required>
                        <option value="">-- Select Teacher --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editEntryDate">Date</label>
                    <input type="date" id="editEntryDate" required>
                </div>
                <div class="form-group">
                    <label for="editEntryStartTime">Start Time</label>
                    <input type="time" id="editEntryStartTime" required>
                </div>
                <div class="form-group">
                    <label for="editEntryEndTime">End Time</label>
                    <input type="time" id="editEntryEndTime" required>
                </div>
                <div class="form-group">
                    <label>Calculated Hours</label>
                    <div id="editEntryCalculatedHours" style="padding: 10px; background: #f0f9ff; border-radius: 6px; font-weight: 500; color: #0369a1;">
                        Select start and end times
                    </div>
                </div>
                <div class="form-group">
                    <label for="editEntryNotes">Notes (Optional)</label>
                    <textarea id="editEntryNotes" rows="3"></textarea>
                </div>
                <div class="form-error" id="editTimeEntryError"></div>
                <button type="submit" class="btn btn-primary">Update Entry</button>
            </form>
        </div>
    </div>

    <!-- Email Settings Modal -->
    <div id="emailSettingsModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close" data-modal="emailSettingsModal">&times;</span>
            <h3>📧 Email & SMTP Settings</h3>
            <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 20px;">
                Configure SMTP settings for weekly email reports sent every Friday at 3 PM Pacific Time.
            </p>

            <form id="emailSettingsForm">
                <h4 style="margin-bottom: 15px; color: var(--primary-color);">SMTP Configuration</h4>

                <div class="form-group">
                    <label for="smtpHost">SMTP Host *</label>
                    <input type="text" id="smtpHost" placeholder="smtp.gmail.com" required>
                    <small>Gmail SMTP relay: smtp.gmail.com</small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="smtpPort">SMTP Port *</label>
                        <input type="number" id="smtpPort" value="587" required>
                        <small>TLS: 587, SSL: 465</small>
                    </div>

                    <div class="form-group">
                        <label for="smtpEncryption">Encryption *</label>
                        <select id="smtpEncryption" required>
                            <option value="tls">TLS</option>
                            <option value="ssl">SSL</option>
                            <option value="none">None</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="smtpUsername">SMTP Username</label>
                    <input type="text" id="smtpUsername" placeholder="Optional (for authentication)">
                    <small>Leave blank if using IP authentication</small>
                </div>

                <div class="form-group">
                    <label for="smtpPassword">SMTP Password</label>
                    <input type="password" id="smtpPassword" placeholder="Optional (for authentication)">
                    <small>Leave blank if using IP authentication or to keep existing password</small>
                </div>

                <h4 style="margin: 25px 0 15px; color: var(--primary-color);">Sender Configuration</h4>

                <div class="form-group">
                    <label for="fromEmail">From Email</label>
                    <input type="email" id="fromEmail" placeholder="noreply@bayareacheder.org">
                    <small>Leave blank to auto-generate from domain (noreply@bayareacheder.org)</small>
                </div>

                <div class="form-group">
                    <label for="fromName">From Name</label>
                    <input type="text" id="fromName" placeholder="Bay Area Cheder">
                    <small>Leave blank to use site name</small>
                </div>

                <h4 style="margin: 25px 0 15px; color: var(--primary-color);">Email Configuration</h4>

                <div class="form-group">
                    <label for="recipientEmail">Recipient Email *</label>
                    <input type="email" id="recipientEmail" placeholder="admin@example.com" required>
                    <small>Where to send the weekly reports</small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="reportDay">Report Day</label>
                        <select id="reportDay">
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday" selected>Friday</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reportTime">Report Time (Pacific)</label>
                        <input type="time" id="reportTime" value="15:00">
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" id="sendWeeklyReport" checked>
                        Enable weekly email reports
                    </label>
                </div>

                <!-- SMTP Test Section -->
                <div style="background: var(--bg-color); padding: 20px; border-radius: var(--radius); margin: 20px 0;">
                    <h4 style="margin: 0 0 10px; color: var(--primary-color);">Test SMTP Connection</h4>
                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 15px;">
                        Test your SMTP configuration before saving. This will connect to the server and verify authentication.
                    </p>
                    <button type="button" id="testSmtpBtn" class="btn btn-secondary">🔍 Test Connection</button>
                    <button type="button" id="sendTestReportBtn" class="btn btn-secondary" style="margin-left: 10px;">📨 Send Test Report</button>
                </div>

                <!-- SMTP Log -->
                <div id="smtpLogContainer" style="display: none; background: #1e293b; color: #e2e8f0; padding: 15px; border-radius: var(--radius); margin: 15px 0; max-height: 300px; overflow-y: auto; font-family: 'Courier New', monospace; font-size: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <strong style="color: #60a5fa;">SMTP Debug Log:</strong>
                        <button type="button" id="clearLogBtn" style="background: #475569; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">Clear</button>
                    </div>
                    <div id="smtpLog"></div>
                </div>

                <div class="form-error" id="emailSettingsError"></div>
                <div class="form-success" id="emailSettingsSuccess"></div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">💾 Save Settings</button>
                    <button type="button" class="btn btn-secondary" data-modal="emailSettingsModal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
