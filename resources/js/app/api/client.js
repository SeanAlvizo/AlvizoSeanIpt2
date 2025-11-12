export async function getJSON(url) {
  const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
  if (!res.ok) throw new Error('Request failed: ' + res.status);
  return await res.json();
}

async function postJSON(url, body) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(body)
  });
  const text = await res.text();
  let data;
  try { data = text ? JSON.parse(text) : null; } catch (e) { /* ignore */ }
  if (!res.ok) {
      let msg = 'HTTP ' + res.status;
    if (data) {
      if (data.errors && typeof data.errors === 'object') {
        // flatten first few validation messages for readability
        const parts = [];
        Object.keys(data.errors).forEach((field) => {
          const arr = data.errors[field];
          if (Array.isArray(arr) && arr.length) {
            parts.push(arr[0]);
          }
        });
        if (parts.length) msg = parts.join('\n');
      } else if (data.message) {
        msg = data.message;
      } else {
        try { msg = JSON.stringify(data); } catch (_) {}
      }
    } else if (text) {
      msg = text;
    }
    throw new Error(msg);
  }
  return data;
}

async function putJSON(url, body) {
  const res = await fetch(url, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(body)
  });
  const text = await res.text();
  let data;
  try { data = text ? JSON.parse(text) : null; } catch (e) { /* ignore */ }
  if (!res.ok) {
    let msg = 'HTTP ' + res.status;
    if (data) {
      if (data.errors && typeof data.errors === 'object') {
        const parts = [];
        Object.keys(data.errors).forEach((field) => {
          const arr = data.errors[field];
          if (Array.isArray(arr) && arr.length) {
            parts.push(arr[0]);
          }
        });
        if (parts.length) msg = parts.join('\n');
      } else if (data.message) {
        msg = data.message;
      } else {
        try { msg = JSON.stringify(data); } catch (_) {}
      }
    } else if (text) {
      msg = text;
    }
    throw new Error(msg);
  }
  return data;
}

export const API = {
  stats: () => getJSON('/api/stats'),
  faculty: () => getJSON('/api/faculty'),
  students: () => getJSON('/api/students'),
  createFaculty: (body) => postJSON('/api/faculty', body),
  createStudent: (body) => postJSON('/api/students', body),
  updateFaculty: (id, body) => putJSON(`/api/faculty/${id}`, body),
  updateStudent: (id, body) => putJSON(`/api/students/${id}`, body),
  deleteFaculty: (id) => fetch(`/api/faculty/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } }).then(r => { if(!r.ok && r.status !== 204) throw new Error('Delete failed'); }),
  deleteStudent: (id) => fetch(`/api/students/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } }).then(r => { if(!r.ok && r.status !== 204) throw new Error('Delete failed'); }),
  restoreFaculty: (id) => postJSON(`/api/faculty/${id}/restore`, {}),
  restoreStudent: (id) => postJSON(`/api/students/${id}/restore`, {})
};


