<!-- Admin reports page: displays system report totals and report filters. -->
<section class="stats">
            
                <article class="stat">
                    <span class="stat-icon">▣</span>

                    <div>
                        <p>Total Requests</p>
                        <h2>248</h2>
                    </div>
                </article>
            
                <article class="stat">
                    <span class="stat-icon">✓</span>

                    <div>
                        <p>Approved</p>
                        <h2>210</h2>
                    </div>
                </article>
            
                <article class="stat">
                    <span class="stat-icon">×</span>

                    <div>
                        <p>Rejected</p>
                        <h2>18</h2>
                    </div>
                </article>
            
                <article class="stat">
                    <span class="stat-icon">◷</span>

                    <div>
                        <p>Pending</p>
                        <h2>20</h2>
                    </div>
                </article>
            
        </section>
    
                <section class="panel">

                    <h3>Generate System Report</h3>

                    <br>

                    <form class="form-grid">

                        <label>
                            Report Type

                            <select>
                                <option>Overall System Report</option>
                                <option>User Accounts Report</option>
                                <option>Equipment Inventory Report</option>
                                <option>Borrowing Transactions Report</option>
                            </select>
                        </label>

                        <label>
                            Start Date
                            <input type="date">
                        </label>

                        <label>
                            End Date
                            <input type="date">
                        </label>

                        <div class="form-actions">
                            <button class="btn">Generate Report</button>
                        </div>

                    </form>

                </section>
