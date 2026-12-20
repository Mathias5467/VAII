import { useState } from 'react'
import { postForm } from './api'

const inputClass =
  'w-full rounded-md border border-line-strong bg-surface px-3 py-2 focus:outline-2 focus:outline-accent'

export default function LoginForm() {
  const [error, setError] = useState('')
  const [busy, setBusy] = useState(false)

  const submit = (e) => {
    e.preventDefault()

    const form = Object.fromEntries(new FormData(e.currentTarget))
    setBusy(true)
    setError('')

    postForm('?c=authApi&a=login', { username: form.username, password: form.password })
      .then((result) => window.location.assign(result.redirect))
      .catch((err) => {
        setError(err.message)
        setBusy(false)
      })
  }

  return (
    <div className="rounded-xl border border-line bg-surface p-6 shadow-sm">
      <h1 className="mb-4 text-2xl font-bold">Prihlásenie</h1>

      {error && (
        <div role="alert" className="mb-4 rounded-md bg-danger/10 px-3 py-2 text-sm text-danger">
          <i className="fa-solid fa-circle-exclamation mr-1"></i>
          {error}
        </div>
      )}

      <form onSubmit={submit} className="space-y-4">
        <div>
          <label htmlFor="username" className="mb-1 block text-sm font-semibold">Prihlasovacie meno</label>
          <input id="username" name="username" type="text" required autoFocus className={inputClass} />
        </div>

        <div>
          <label htmlFor="password" className="mb-1 block text-sm font-semibold">Heslo</label>
          <input id="password" name="password" type="password" required className={inputClass} />
        </div>

        <button
          type="submit"
          disabled={busy}
          className="w-full cursor-pointer rounded-md bg-ink px-4 py-2 font-semibold text-surface hover:bg-ink-soft disabled:cursor-not-allowed disabled:opacity-60"
        >
          {busy ? 'Prihlasujem...' : 'Prihlásiť sa'}
        </button>
      </form>
    </div>
  )
}