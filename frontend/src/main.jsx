import { createRoot } from 'react-dom/client'
import './globals.css'
import EquipmentTable from './EquipmentTable'
import VehicleBoxes from './VehicleBoxes'
import Dashboard from './Dashboard'
import LoginForm from './LoginForm'

const components = { EquipmentTable, VehicleBoxes, Dashboard, LoginForm }

document.querySelectorAll('[data-react]').forEach((el) => {
  const Component = components[el.dataset.react]
  if (Component) {
    const config = JSON.parse(el.dataset.config ?? '{}')
    createRoot(el).render(<Component config={config}/>)
  }
})