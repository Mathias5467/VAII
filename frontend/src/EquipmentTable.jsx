import { useEffect, useState } from 'react'
import { getJson, postForm } from './api'
import { ArrowDown, ArrowUp, ChevronLeft, ChevronRight, ChevronsUpDown } from 'lucide-react';

const emptyFilters = { search: '', category_id: '', status: '', box: '' }

const badgeClasses = {
  'Dostupná': 'badge-ok',
  'V servise': 'badge-warn',
  'Poškodená': 'badge-danger',
}

const inputClass = 'rounded-md border border-line-strong bg-surface px-3 py-2 text-sm focus:outline-2 focus:outline-accent';

function SortHeader({ label, column, sort, onSort }) {
  const active = sort.column === column;
  const Icon = !active ? ChevronsUpDown : sort.dir === 'asc' ? ArrowUp : ArrowDown;

  return (
    <th aria-sort={active ? (sort.dir === 'asc' ? 'ascending' : 'descending') : 'none'}>
      <button
        type="button"
        onClick={() => onSort(column)}
        className="inline-flex cursor-pointer items-center gap-1 font-semibold"
      >
        {label} <Icon size={14} />
      </button>
    </th>
  )
}

export default function EquipmentTable({ config }) {
    const [filters, setFilters] = useState(emptyFilters);
    const [page, setPage] = useState(1);
    const [data, setData] = useState({ items: [], total: 0, page: 1, pages: 1 });
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [savingId, setSavingId] = useState(null);
    const [sort, setSort] = useState({ column: 'name', dir: 'asc' });

    // nacitanie dat objekt rozlozi do parametrov
    // poziadavka az 250 ms po poslednej zmene
    // AbortController ak sa stav zmeni skor ako odpoved dorazi, stara poziadavka sa zrusi
    useEffect(() => {
        const controller = new AbortController();
        setLoading(true);

        const timer = setTimeout(() => {
            const params = new URLSearchParams({ c: 'equipment', a: 'list', page, sort: sort.column, dir: sort.dir, ...filters })

            getJson('?' + params, controller.signal)
                .then((result) => {
                setData(result)
                setError('')
                })
                .catch((e) => {
                if (e.name !== 'AbortError') setError(e.message)
                })
                .finally(() => {
                if (!controller.signal.aborted) setLoading(false)
                })
            }, 250)

            return () => {
            clearTimeout(timer)
            controller.abort()
            }
    }, [filters, page, sort])

    const changeFilter = (key, value) => {
        setFilters({ ...filters, [key]: value })
        setPage(1)
    }

    const resetFilters = () => {
        setFilters(emptyFilters)
        setPage(1)
    }
    
    const changeSort = (column) => {
        setSort((current) => ({
            column,
            dir: current.column === column && current.dir === 'asc' ? 'desc' : 'asc',
        }))
        setPage(1)
    }

    const changeStatus = (item, status) => {
        setSavingId(item.id)

        postForm('?c=equipment&a=changeStatus', { id: item.id, status })
        .then((updated) => {
            setData((current) => ({
            ...current,
            items: current.items.map((row) => (row.id === updated.id ? updated : row)),
            }))
            setError('')
        })
        .catch((e) => setError(e.message))
        .finally(() => setSavingId(null))
    }

    return (
        <div>
        <div className="card mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]">
            <input
                type="text"
                value={filters.search}
                onChange={(e) => changeFilter('search', e.target.value)}
                placeholder="Hľadať SN alebo názov..."
                aria-label="Hľadať"
                className={inputClass}
            />
            <select
                value={filters.category_id}
                onChange={(e) => changeFilter('category_id', e.target.value)}
                aria-label="Kategória"
                className={inputClass}
            >
                <option value="">Všetky kategórie</option>
                {config.categories.map((category) => (
                    <option key={category.id} value={category.id}>{category.name}</option>
                ))}
            </select>
            <select
                value={filters.status}
                onChange={(e) => changeFilter('status', e.target.value)}
                aria-label="Stav"
                className={inputClass}
            >
                <option value="">Všetky stavy</option>
                {config.statuses.map((status) => (
                    <option key={status} value={status}>{status}</option>
                ))}
            </select>
            <select
                value={filters.box}
                onChange={(e) => changeFilter('box', e.target.value)}
                aria-label="Box"
                className={inputClass}
            >
                <option value="">Všetky boxy</option>
                <option value="none">Sklad</option>
                {config.boxes.map((box) => (
                    <option key={box.id} value={box.id}>{box.code}</option>
                ))}
            </select>
            <button type="button" className="btn" onClick={resetFilters}>Zrušiť filtre</button>
        </div>

        {error && <div className="alert mb-4">{error}</div>}

        <p className="mb-3 text-sm text-muted">Zobrazených {data.items.length} z {data.total}</p>

        <div className={'card overflow-x-auto p-0' + (loading ? ' opacity-60' : '')}>
            <table className="data-table">
            <thead>
                <tr>
                    <SortHeader label="SN" column="serial_number" sort={sort} onSort={changeSort} />
                    <SortHeader label="Zariadenie" column="name" sort={sort} onSort={changeSort} />
                    <SortHeader label="Kategória" column="category" sort={sort} onSort={changeSort} />
                    <SortHeader label="Box" column="box" sort={sort} onSort={changeSort} />
                    <SortHeader label="Stav" column="status" sort={sort} onSort={changeSort} />
                    <th>Akcie</th>
                </tr>
            </thead>
            <tbody>
                {data.items.map((item) => (
                <tr key={item.id}>
                    <td data-label="SN" className="mono">{item.serial_number}</td>
                    <td data-label="Zariadenie" className="font-semibold">{item.name}</td>
                    <td data-label="Kategória">{item.category}</td>
                    <td data-label="Box">
                    <span className="rounded bg-page px-2 py-0.5 font-mono text-xs">{item.box}</span>
                    </td>
                    <td data-label="Stav">
                        <select
                            value={item.status}
                            disabled={savingId === item.id}
                            onChange={(e) => changeStatus(item, e.target.value)}
                            aria-label={'Stav zariadenia ' + item.name}
                            className={'badge cursor-pointer ' + (badgeClasses[item.status] ?? 'badge-ok')}
                        >
                            {config.statuses.map((status) => (
                            <option key={status} value={status}>{status}</option>
                            ))}
                        </select>
                    </td>
                    <td data-label="Akcie">
                    <div className="flex gap-3">
                        <a href={'?c=equipment&a=edit&id=' + item.id} className="link-action">Upraviť</a>
                        {config.isAdmin && (
                        <form
                            action="?c=equipment&a=delete"
                            method="post"
                            onSubmit={(e) => {
                            if (!window.confirm('Naozaj chcete zmazať toto zariadenie?')) e.preventDefault()
                            }}
                        >
                            <input type="hidden" name="id" value={item.id} />
                            <button type="submit" className="link-danger cursor-pointer">Zmazať</button>
                        </form>
                        )}
                    </div>
                    </td>
                </tr>
                ))}
                {!loading && data.items.length === 0 && (
                <tr>
                    <td colSpan="6" className="text-center text-muted">Nič sa nenašlo.</td>
                </tr>
                )}
            </tbody>
            </table>
        </div>

        <div className="mt-4 flex items-center justify-between text-sm">
            <button
                type="button"
                className="btn disabled:cursor-not-allowed disabled:opacity-50"
                disabled={data.page <= 1}
                onClick={() => setPage(data.page - 1)}
            >
                <ChevronLeft size={16} /> Predchádzajúca
            </button>
            <span className="text-muted">Strana {data.page} z {data.pages}</span>
            <button
                type="button"
                className="btn disabled:cursor-not-allowed disabled:opacity-50"
                disabled={data.page >= data.pages}
                onClick={() => setPage(data.page + 1)}
            >
                Nasledujúca <ChevronRight size={16} />
            </button>
        </div>
        </div>
    )
}