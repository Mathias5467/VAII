import { createRoot } from 'react-dom/client'
import './globals.css'
import EquipmentTable from './EquipmentTable'

const components = { EquipmentTable }

document.querySelectorAll('[data-react]').forEach((el) => {
  const Component = components[el.dataset.react]
  if (Component) {
    const config = JSON.parse(el.dataset.config ?? '{}')
    createRoot(el).render(<Component config={config}/>)
  }
})