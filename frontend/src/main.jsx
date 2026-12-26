import { createRoot } from 'react-dom/client'
import './globals.css'
import EquipmentTable from './EquipmentTable'
import VehicleBoxes from './VehicleBoxes'
import Dashboard from './Dashboard'

const components = { EquipmentTable, VehicleBoxes, Dashboard }

// najde prvky s data-react podla mena vyberie component
// z data-config vytvori objekt a vykresli ho cez createRoot
// je to kusok kodu v reacte v php strankach
document.querySelectorAll('[data-react]').forEach((el) => {
  const Component = components[el.dataset.react]
  if (Component) {
    const config = JSON.parse(el.dataset.config ?? '{}')
    createRoot(el).render(<Component config={config}/>)
  }
})