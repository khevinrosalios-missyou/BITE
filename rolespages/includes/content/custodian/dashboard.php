<!-- Custodian dashboard: shows inventory summaries, requests, and recent activity. -->
<section class="stats-grid">
        <article class="stat-card"><div class="stat-icon blue">▤</div><div><p>Total Equipment</p><h2></h2><small>Registered equipment</small></div></article>
        <article class="stat-card"><div class="stat-icon cyan">✓</div><div><p>Borrowing Available</p><h2></h2><small>Available to borrow</small></div></article>
        <article class="stat-card"><div class="stat-icon orange">◷</div><div><p>Total Pending</p><h2></h2><small>Awaiting review</small></div></article>
        <article class="stat-card"><div class="stat-icon purple">⇧</div><div><p>Currently Borrowed</p><h2></h2><small>Active transactions</small></div></article>
    </section>
    <section class="content-grid">
        <article class="panel wide-panel"><div class="panel-heading"><div><h3>Recent Borrowing Requests</h3><p>Latest student requests</p></div><a href="index.php?page=requests">View all</a></div>
        <div class="table-wrap"><table><thead><tr><th>Request ID</th><th>Student</th><th>Equipment</th><th>Quantity</th><th>Date</th><th>Status</th></tr></thead>
    <tbody><tr><td>BR-0001</td><td>Juan Dela Cruz</td><td>Laptop</td><td>1</td><td>Dec 20, 2026</td><td><span class="status pending">Pending</span></td></tr><tr><td>BR-0002</td><td>Maria Santos</td><td>Projector</td><td>1</td><td>Dec 20, 2026</td><td><span class="status pending">Pending</span></td></tr><tr><td>BR-0003</td><td>Mark Reyes</td><td>HDMI Cable</td><td>2</td><td>Dec 19, 2026</td><td><span class="status approved">Approved</span></td></tr></tbody></table></div></article>
        <article class="panel"><div class="panel-heading"><div><h3>Equipment Summary</h3><p>Current inventory overview</p></div></div>
            <div class="summary-row"><span>Available</span><strong>100</strong></div>
            <div class="progress"><span style="width:67%"></span></div>
            <div class="summary-row"><span>Borrowed</span><strong>38</strong></div>
            <div class="progress cyan-progress"><span style="width:25%"></span></div>
            <div class="summary-row"><span>Damaged</span><strong>8</strong></div>
            <div class="progress orange-progress"><span style="width:8%"></span></div>
            <div class="summary-row"><span>Unavailable</span><strong>4</strong></div>
            <div class="progress gray-progress"><span style="width:4%"></span></div>
        </article>
    </section>
    <section class="panel"><div class="panel-heading"><div><h3>Recent Activities</h3><p>Latest actions in the system</p></div></div>
        <div class="activity-list"><div class="activity-item"><span class="activity-dot green-dot"></span><div><strong>Equipment returned</strong><p>Juan Dela Cruz returned a Laptop.</p><small>Today, 10:30 AM</small></div></div>
        <div class="activity-item"><span class="activity-dot blue-dot"></span><div><strong>New borrowing request</strong><p>Maria Santos submitted a Projector request.</p><small>Today, 9:45 AM</small></div></div>
        <div class="activity-item"><span class="activity-dot orange-dot"></span><div><strong>Equipment reported damaged</strong><p>One HDMI Cable was reported damaged.</p><small>Yesterday, 3:15 PM</small></div></div></div>
    </section>
