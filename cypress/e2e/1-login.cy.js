/// <reference types="cypress" />
import { slowCypressDown } from 'cypress-slow-down'

slowCypressDown() // slows down each command by 500ms

describe('Login', () => {
    it('deve autenticar com credenciais válidas e redirecionar para a home', { scrollBehavior: false }, () => {
        cy.visit('http://localhost/')
        // abrir página de login via link (testa a navegação também)
        cy.get('[data-cy=login-link]').click()

        cy.get('[data-cy=email]').clear().type('ivopontes@outlook.com')
        cy.get('[data-cy=password]').clear().type('123456789')
        cy.get('[data-cy=login-submit]').click()

        // após login, a home deve mostrar saudação com o nome do usuário
        cy.contains('Olá,').should('exist')
        // e devemos estar na rota home
        cy.url().should('match', /\/$/)
    })

    it('falha ao autenticar com senha incorreta', { scrollBehavior: false }, () => {
        cy.visit('http://localhost/login')
        cy.get('[data-cy=email]').clear().type('ivopontes@outlook.com')
        cy.get('[data-cy=password]').clear().type('wrong-password')
        cy.get('[data-cy=login-submit]').click()

        // espera-se uma mensagem de erro exibida na tela
        cy.get('.text-red-600').should('contain', 'Credenciais')
    })
})