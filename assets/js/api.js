async function apiCall(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: { 'Content-Type': 'application/json' }
    };

    if (data && ['POST', 'PUT'].includes(method)) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    if (response.status === 401) {
        window.location.href = 'index.php?error=sesion_expirada';
        return null;
    }

    const result = await response.json();
    return result;
}
