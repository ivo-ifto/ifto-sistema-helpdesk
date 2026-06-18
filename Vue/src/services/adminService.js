import axios from 'axios'

const API = 'http://localhost:8000/api'

export default {
  async fetchTickets(token) {
    const resp = await axios.get(`${API}/tickets`, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  async fetchUsers(token) {
    const resp = await axios.get(`${API}/admin/users`, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  async updateTicket(token, id, payload) {
    const resp = await axios.patch(`${API}/admin/tickets/${id}`, payload, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  },
  async updateUserRole(token, id, role) {
    const resp = await axios.patch(`${API}/admin/users/${id}/role`, { role }, { headers: { Authorization: `Bearer ${token}` } })
    return resp.data
  }
}