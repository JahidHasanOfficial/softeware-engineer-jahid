@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
        <div class="grid">
            <div class="card">
                <h4>Total Projects</h4>
                <div class="value">24</div>
                <span class="pill green">+4 this month</span>
            </div>
            <div class="card">
                <h4>Published Posts</h4>
                <div class="value">58</div>
                <span class="pill blue">+12 this month</span>
            </div>
            <div class="card">
                <h4>Clients</h4>
                <div class="value">14</div>
                <span class="pill green">Active</span>
            </div>
            <div class="card">
                <h4>Revenue (YTD)</h4>
                <div class="value">$68,400</div>
                <span class="pill blue">Forecast · $92k</span>
            </div>
        </div>

        <div class="card table-card">
            <h3>Recent Projects</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Client</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>E-Commerce Platform</td>
                        <td><span class="pill blue">In Progress</span></td>
                        <td>ABC Corp</td>
                        <td>2d ago</td>
                    </tr>
                    <tr>
                        <td>Portfolio Website</td>
                        <td><span class="pill green">Completed</span></td>
                        <td>Self</td>
                        <td>1w ago</td>
                    </tr>
                    <tr>
                        <td>Analytics Dashboard</td>
                        <td><span class="pill blue">In Review</span></td>
                        <td>XYZ Tech</td>
                        <td>3d ago</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card table-card">
            <h3>Recent Posts</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Published</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a class="link" href="#">Getting Started with Laravel</a></td>
                        <td><span class="pill green">Published</span></td>
                        <td>1,245</td>
                        <td>Today</td>
                    </tr>
                    <tr>
                        <td><a class="link" href="#">Best Practices for React</a></td>
                        <td><span class="pill green">Published</span></td>
                        <td>980</td>
                        <td>3d ago</td>
                    </tr>
                    <tr>
                        <td><a class="link" href="#">Scaling Laravel Apps</a></td>
                        <td><span class="pill blue">Draft</span></td>
                        <td>—</td>
                        <td>Draft</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
@endsection

