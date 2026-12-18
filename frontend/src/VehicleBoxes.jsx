import { useState } from 'react'
import { postJson } from './api'

const badgeClasses = {
  'Dostupné': 'badge-ok',
  'V servise': 'badge-warn',
  'Mimo prevádzky': 'badge-danger',
}

export default function VehicleBoxes({ config }) {
  const [state, setState] = useState(config.state)
  const [selected, setSelected] = useState('')
  const [busy, setBusy] = useState(false)
  const [error, setError] = useState('')

  const send = (action, body) => {
    setBusy(true)

    return postJson('?c=vehicle&a=' + action, { id: state.id, ...body })
      .then((next) => {
        setState(next)
        setError('')
        return true
      })
      .catch((e) => {
        setError(e.message)
        return false
      })
      .finally(() => setBusy(false))
  }

  const load = () => send('loadBox', { box_id: Number(selected) }).then((ok) => ok && setSelected(''))

  const used = state.boxes.length
  const percent = Math.min(100, Math.round((used / state.capacity) * 100))
  const full = used >= state.capacity

  return (
    <div className="max-w-2xl space-y-6">
      {error && <div className="alert">{error}</div>}

      <div className="card">
        <div className="mb-4 flex items-center justify-between gap-4">
          <h2 className="text-lg font-bold">Stav vozidla</h2>
          {config.canChangeStatus ? (
            <select
              value={state.status}
              disabled={busy}
              onChange={(e) => send('changeStatus', { status: e.target.value })}
              aria-label="Stav vozidla"
              className={'badge cursor-pointer ' + (badgeClasses[state.status] ?? 'badge-ok')}
            >
              {config.statuses.map((status) => (
                <option key={status} value={status}>{status}</option>
              ))}
            </select>
          ) : (
            <span className={'badge ' + (badgeClasses[state.status] ?? 'badge-ok')}>{state.status}</span>
          )}
        </div>

        <p className="mb-2 text-sm">Naložené boxy: <strong>{used} / {state.capacity}</strong></p>
        <div className="h-2 rounded bg-line">
          <div className="h-2 rounded bg-accent" style={{ width: percent + '%' }} />
        </div>
      </div>

      <div className="card">
        <h2 className="mb-3 text-lg font-bold">Naložené boxy</h2>

        {state.boxes.length === 0 && <p className="text-muted">Vozidlo nemá priradené žiadne boxy.</p>}

        <ul className="space-y-2">
          {state.boxes.map((box) => (
            <li key={box.id} className="flex items-center justify-between gap-4">
              <span>
                <span className="font-mono font-semibold">{box.code}</span>
                <span className="text-muted"> – {box.description}</span>
              </span>
              {config.canManage && (
                <button
                  type="button"
                  disabled={busy}
                  onClick={() => send('unloadBox', { box_id: box.id })}
                  className="link-danger cursor-pointer"
                >
                  Vyložiť
                </button>
              )}
            </li>
          ))}
        </ul>

        {config.canManage && (
          <div className="mt-6 flex gap-3">
            <select
              value={selected}
              onChange={(e) => setSelected(e.target.value)}
              aria-label="Box na naloženie"
              className="flex-1 rounded-md border border-line-strong bg-surface px-3 py-2 text-sm"
            >
              <option value="">Vyberte box na naloženie</option>
              {state.available.map((box) => (
                <option key={box.id} value={box.id}>{box.code} – {box.description}</option>
              ))}
            </select>
            <button
              type="button"
              className="btn btn-primary disabled:cursor-not-allowed disabled:opacity-50"
              disabled={busy || selected === '' || full}
              onClick={load}
            >
              Naložiť
            </button>
          </div>
        )}
        {config.canManage && full && <p className="mt-2 text-sm text-danger">Vozidlo je plné.</p>}
      </div>
    </div>
  )
}