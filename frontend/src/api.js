export async function getJson(url, signal) {
  const response = await fetch(url, {
    headers: { Accept: 'application/json' },
    signal,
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