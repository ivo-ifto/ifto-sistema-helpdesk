import axios from 'axios'

const API = 'http://localhost:8000/api'

export default {
  async fetchTickets(token) {
    const resp = await axios.get(`${API}/tickets`, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  async fetchUsers(token) {
    const resp = await axios.get(`${API}/users`, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  async updateTicket(token, id, payload) {
    const resp = await axios.patch(`${API}/tickets/${id}`, payload, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  // novo: atualizar role do usuário
  async updateUserRole(token, id, role) {
    const resp = await axios.patch(`${API}/users/${id}/role`, { role }, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  }
}