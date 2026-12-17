import { createRoot } from 'react-dom/client'
import './globals.css'

function Hello() {
  return <p className="font-display text-ink">React funguje</p>
}

const components = { Hello }

document.querySelectorAll('[data-react]').forEach((el) => {
  const Component = components[el.dataset.react]
  if (Component) {
    createRoot(el).render(<Component />)
  }
})