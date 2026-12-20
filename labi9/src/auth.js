const STORAGE_KEY = 'session';
const SESSION_TIME = 60 * 60 * 1000;

const users = [
    { id: 1, email: 'admin@admin.com', password: 'admin', first_name: 'Admin', last_name: 'Admin' },
    { id: 2, email: 'user@mail.com', password: '12345', first_name: 'Ivan', last_name: 'Petrov' }
];

export async function login(email, password) {
    await new Promise((resolve) => setTimeout(resolve, 500));

    const user = users.find((item) => item.email === email && item.password === password);

    if (!user) {
        throw new Error('The email or password is incorrect.');
    }

    return {
        token: 'demo-token-' + user.id,
        user: { id: user.id, email: user.email, first_name: user.first_name, last_name: user.last_name }
    };
}

export function saveSession(token, user) {
    const session = {
        token: token,
        user: user,
        expiresAt: Date.now() + SESSION_TIME
    };
    localStorage.setItem(STORAGE_KEY, JSON.stringify(session));
    return session;
}

export function loadSession() {
    const text = localStorage.getItem(STORAGE_KEY);
    if (!text) {
        return null;
    }

    try {
        const session = JSON.parse(text);
        if (!session.token || session.expiresAt < Date.now()) {
            localStorage.removeItem(STORAGE_KEY);
            return null;
        }
        return session;
    } catch {
        localStorage.removeItem(STORAGE_KEY);
        return null;
    }
}

export function clearSession() {
    localStorage.removeItem(STORAGE_KEY);
}
