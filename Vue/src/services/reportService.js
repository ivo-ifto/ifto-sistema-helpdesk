import axios from 'axios'

export default {
  async fetchTickets(token) {
    const resp = await axios.get('http://localhost:8000/api/tickets', {
      headers: { Authorization: `Bearer ${token}` }
    })
    return resp.data
  }
}