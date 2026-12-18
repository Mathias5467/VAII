import { useCallback, useEffect, useState } from 'react'
import { RefreshCw } from 'lucide-react'
import { getJson } from './api'

const segmentColors = {
  'Dostupná': 'bg-ok',
  'V servise': 'bg-accent',
  'Poškodená': 'bg-danger',
}

const dateFormat = new Intl.DateTimeFormat('sk-SK')

function StatCard({ label, value, note, valueClass = '' }) {
  return (
    <div className="card">
      <p className="text-sm text-muted">{label}</p>
      <p className={'mt-1 font-display text-4xl font-bold ' + valueClass}>{value}</p>
      {note && <p className="mt-1 text-xs text-muted">{note}</p>}
    </div>
  )
}

export default function Dashboard() {
  const [stats, setStats] = useState(null)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(true)

  const load = useCallback(() => {
    setLoading(true)

    getJson('?c=home&a=stats')
      .then((data) => {
        setStats(data)
        setError('')
      })
      .catch((e) => setError(e.message))
      .finally(() => setLoading(false))
  }, [])

  useEffect(() => {
    load()
  }, [load])

  if (!stats) {
    return error ? <div className="alert">{error}</div> : <p className="text-muted">Načítavam...</p>
  }

  return (
    <div className="space-y-6">
      <div className="flex justify-end">
        <button type="button" className="btn" onClick={load} disabled={loading}>
          <RefreshCw size={16} className={loading ? 'animate-spin' : ''} /> Obnoviť
        </button>
      </div>

      {error && <div className="alert">{error}</div>}

      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Technika spolu" value={stats.equipment.total} />
        <StatCard label="Dostupná" value={stats.equipment.counts['Dostupná']} valueClass="text-ok" />
        <StatCard label="V servise" value={stats.equipment.counts['V servise']} valueClass="text-warn" />
        <StatCard label="Poškodená" value={stats.equipment.counts['Poškodená']} valueClass="text-danger" />
      </div>

      <div className="grid gap-4 lg:grid-cols-3">
        <div className="card lg:col-span-2">
          <h2 className="mb-4 text-lg font-bold">Technika podľa kategórií</h2>

          <div className="space-y-3">
            {stats.categories.map((category) => {
              const total = Object.values(category.counts).reduce((sum, count) => sum + count, 0)

              return (
                <div key={category.name} className="grid grid-cols-[8rem_1fr_2rem] items-center gap-3 text-sm">
                  <span className="truncate">{category.name}</span>
                  <div className="flex h-3 overflow-hidden rounded bg-line-soft">
                    {Object.entries(category.counts).map(
                      ([status, count]) =>
                        count > 0 && (
                          <div
                            key={status}
                            className={segmentColors[status]}
                            style={{ width: (count / total) * 100 + '%' }}
                            title={status + ': ' + count}
                          />
                        ),
                    )}
                  </div>
                  <span className="text-right text-muted">{total}</span>
                </div>
              )
            })}
          </div>

          <div className="mt-5 flex flex-wrap gap-4 text-xs text-muted">
            {Object.entries(segmentColors).map(([status, color]) => (
              <span key={status} className="inline-flex items-center gap-1">
                <span className={'inline-block h-2 w-2 rounded-full ' + color} /> {status}
              </span>
            ))}
          </div>
        </div>

        <div className="card">
          <h2 className="mb-4 text-lg font-bold">Vozidlá</h2>
          <p className="font-display text-4xl font-bold">
            {stats.vehicles.counts['Dostupné']} <span className="text-lg text-muted">/ {stats.vehicles.total}</span>
          </p>
          <p className="mb-3 text-xs text-muted">vozidiel je dostupných</p>
          <ul className="space-y-1 text-sm">
            {Object.entries(stats.vehicles.counts).map(([status, count]) => (
              <li key={status} className="flex justify-between">
                <span>{status}</span>
                <span className="font-semibold">{count}</span>
              </li>
            ))}
          </ul>
        </div>
      </div>

      <div className="card">
        <h2 className="mb-4 text-lg font-bold">Práve v servise</h2>

        {stats.inService.length === 0 && <p className="text-muted">Nič nie je v servise.</p>}

        <ul className="divide-y divide-line-soft">
          {stats.inService.map((item, index) => (
            <li key={index} className="flex items-center justify-between gap-4 py-2 text-sm">
              <span>
                <span className="font-semibold">{item.name}</span>
                <span className="text-muted"> ({item.kind})</span>
              </span>
              <span className="text-muted">od {dateFormat.format(new Date(item.since))}</span>
            </li>
          ))}
        </ul>
      </div>
    </div>
  )
}