const STATUS_MAP = {
  open: 'aberto',
  in_progress: 'em progresso',
  resolved: 'resolvido',
  closed: 'fechado'
}

export function translateStatus(key) {
  if (!key && key !== '') return ''
  return STATUS_MAP[key] || String(key)
}

export const STATUS_OPTIONS = [
  { value: 'open', label: STATUS_MAP.open },
  { value: 'in_progress', label: STATUS_MAP.in_progress },
  { value: 'resolved', label: STATUS_MAP.resolved },
  { value: 'closed', label: STATUS_MAP.closed }
]

export default translateStatus
