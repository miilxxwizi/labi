import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { login } from '../auth.js';

const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function Login({ onLogin }) {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();

    async function handleSubmit(event) {
        event.preventDefault();
        setError('');

        if (email.trim() === '' || password === '') {
            setError('Email and password are required.');
            return;
        }
        if (!emailPattern.test(email)) {
            setError('Enter a valid email address.');
            return;
        }

        setLoading(true);
        try {
            const result = await login(email, password);
            onLogin(result.token, result.user);
            navigate('/', { replace: true });
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    }

    return (
        <div className="card">
            <h1>Login</h1>
            <form onSubmit={handleSubmit} noValidate>
                <label>
                    Email
                    <input
                        type="email"
                        name="email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        required
                    />
                </label>
                <label>
                    Password
                    <input
                        type="password"
                        name="password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        required
                    />
                </label>
                {error && <p className="error">{error}</p>}
                <button type="submit" disabled={loading}>
                    {loading ? 'Loading...' : 'Login'}
                </button>
            </form>
            <p className="hint">Test user: admin@admin.com / admin</p>
        </div>
    );
}

export default Login;
