import React from 'react';
import { useNavigate } from 'react-router-dom';

function Profile({ session, onLogout }) {
    const navigate = useNavigate();
    const user = session.user;

    function handleLogout() {
        onLogout();
        navigate('/login', { replace: true });
    }

    return (
        <div className="card">
            <h1>Hello, {user.first_name || user.email}!</h1>
            <table>
                <tbody>
                    <tr><td>ID</td><td>{user.id}</td></tr>
                    <tr><td>Name</td><td>{user.first_name} {user.last_name}</td></tr>
                    <tr><td>Email</td><td>{user.email}</td></tr>
                    <tr><td>Token</td><td>{session.token}</td></tr>
                </tbody>
            </table>
            <button type="button" onClick={handleLogout}>Logout</button>
        </div>
    );
}

export default Profile;
