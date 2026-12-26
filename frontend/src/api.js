async function request(url, options = {}) {
  // serveru hovori ze chceme json
  const response = await fetch(url, {
    ...options,
    headers: { Accept: 'application/json', ...options.headers },
  })

  if (response.redirected) {
    window.location.reload()
    throw new Error('Prihlásenie vypršalo.')
  }

  if (!response.ok) {
    const body = await response.json().catch(() => ({}))
    throw new Error(body.status || 'Chyba ' + response.status)
  }

  return response.json()
}

// poziadavka je formular
// odpoved json
export const getJson = (url, signal) => request(url, { signal })

export const postForm = (url, fields) =>
  request(url, {
    method: 'POST',
    body: new URLSearchParams(fields),
  })