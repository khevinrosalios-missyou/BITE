<!-- Admin users page: lists system accounts with roles and available actions. -->
<section class="panel">

                    <div class="toolbar">
                        <div>
                            <h3>User Management</h3>
                            <p>Review account information and access status.</p>
                        </div>

                        <button class="btn" data-action="add">
                            + Add Account
                        </button>
                    </div>

                    <div class="filters">
                        <input
                            type="text"
                            placeholder="Search name or email..."
                            data-search
                        >

                        <select>
                            <option>All Roles</option>
                            <option>Student</option>
                            <option>Custodian</option>
                            <option>Administrator</option>
                        </select>
                    </div>

                    
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th><th>Full Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    
                        <tr>
                            <td>USR-001</td><td>Juan Dela Cruz</td><td>juan.delacruz@school.edu</td><td>Student</td><td><span class="status active">Active</span></td><td><button class="btn btn-light" data-action="edit">Edit</button></td>
                        </tr>
                    
                        <tr>
                            <td>USR-002</td><td>Maria Santos</td><td>maria.santos@school.edu</td><td>Student</td><td><span class="status active">Active</span></td><td><button class="btn btn-light" data-action="edit">Edit</button></td>
                        </tr>
                    
                        <tr>
                            <td>USR-003</td><td>Custodian One</td><td>custodian@school.edu</td><td>Custodian</td><td><span class="status active">Active</span></td><td><button class="btn btn-light" data-action="edit">Edit</button></td>
                        </tr>
                    
                        <tr>
                            <td>USR-004</td><td>Admin User</td><td>admin@school.edu</td><td>Administrator</td><td><span class="status active">Active</span></td><td><button class="btn btn-light" data-action="edit">Edit</button></td>
                        </tr>
                    
                </tbody>
            </table>
        </div>
      

                </section>
