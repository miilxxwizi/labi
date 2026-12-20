import React, { useState } from 'react';
import { Routes, Route, Navigate } from 'react-router-dom';
import Login from './pages/Login.jsx';
import Profile from './pages/Profile.jsx';
import PrivateRoute from './PrivateRoute.jsx';
import { loadSession, saveSession, clearSession } from './auth.js';

function App() {
    const [session, setSession] = useState(loadSession());

    function handleLogin(token, user) {
        setSession(saveSession(token, user));
    }

    function handleLogout() {
        clearSession();
        setSession(null);
    }

    return (
        <Routes>
            <Route
                path="/login"
                element={session ? <Navigate to="/" replace /> : <Login onLogin={handleLogin} />}
            />
            <Route
                path="/"
                element={
                    <PrivateRoute session={session}>
                        <Profile session={session} onLogout={handleLogout} />
                    </PrivateRoute>
                }
            />
            <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
    );
}

export default App;
