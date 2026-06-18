import jsPDF from 'jspdf'
import html2canvas from 'html2canvas'

export async function exportElementToPdf(element, filename = 'relatorio.pdf') {
  if (!element) {
    console.error('exportElementToPdf: elemento inválido (null/undefined)')
    return false
  }

  try {
    const scale = 2
    const canvas = await html2canvas(element, {
      scale,
      useCORS: true,
      allowTaint: false,
      logging: false,
      scrollY: -window.scrollY
    })

    const imgData = canvas.toDataURL('image/png')
    const pdf = new jsPDF('p', 'mm', 'a4')
    const imgProps = pdf.getImageProperties(imgData)
    const pdfWidth = pdf.internal.pageSize.getWidth()
    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width
    pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight)
    pdf.save(filename)
    return true
  } catch (err) {
    console.error('Erro ao gerar PDF:', err)
    // fallback: abrir a imagem em nova aba para permitir download manual
    try {
      const fallbackCanvas = await html2canvas(element, { scale: 1, useCORS: true, logging: false })
      const dataUrl = fallbackCanvas.toDataURL('image/png')
      const w = window.open('about:blank')
      if (w) {
        const img = w.document.createElement('img')
        img.src = dataUrl
        img.style.maxWidth = '100%'
        w.document.body.style.margin = '0'
        w.document.body.appendChild(img)
      }
    } catch (e2) {
      console.error('Fallback também falhou:', e2)
    }
    return false
  }
}

export async function exportElementToPdfSanitized(element, filename = 'relatorio.pdf') {
  if (!element) {
    console.error('exportElementToPdfSanitized: elemento inválido')
    return false
  }

  // Clone the element and replace interactive controls with readable text
  const wrapper = document.createElement('div')
  wrapper.style.position = 'absolute'
  wrapper.style.left = '-9999px'
  wrapper.style.top = '0'
  wrapper.style.width = element.offsetWidth + 'px'

  const clone = element.cloneNode(true)

  // replace selects with their selected option text
  const selects = clone.querySelectorAll('select')
  selects.forEach(s => {
    const text = (s.options && s.options[s.selectedIndex]) ? s.options[s.selectedIndex].text : ''
    const span = document.createElement('span')
    span.textContent = text
    span.className = 'inline-block'
    s.replaceWith(span)
  })

  // replace inputs and textareas with their values
  const inputs = clone.querySelectorAll('input, textarea')
  inputs.forEach(i => {
    const span = document.createElement('span')
    span.textContent = i.value || ''
    i.replaceWith(span)
  })

  wrapper.appendChild(clone)
  document.body.appendChild(wrapper)

  try {
    const ok = await exportElementToPdf(clone, filename)
    return ok
  } finally {
    // cleanup
    try { document.body.removeChild(wrapper) } catch (e) { /* ignore */ }
  }
}