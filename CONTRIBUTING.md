# Guide de Contribution - SoloTrade

Merci de votre intérêt pour contribuer à SoloTrade ! 🎉

## 🤝 Code de Conduite

En participant à ce projet, vous acceptez de respecter notre Code de Conduite. Soyez respectueux, inclusif et professionnel.

## 🚀 Comment Contribuer

### Signaler un Bug 🐛

1. Vérifiez d'abord si le bug n'a pas déjà été signalé dans les [Issues](https://github.com/Yotokod/solotrade/issues)
2. Si non, créez une nouvelle issue avec :
   - Un titre clair et descriptif
   - Une description détaillée du bug
   - Les étapes pour reproduire le problème
   - Le comportement attendu vs le comportement observé
   - Des captures d'écran si pertinent
   - Votre environnement (OS, version PHP, etc.)

### Proposer une Nouvelle Fonctionnalité 💡

1. Ouvrez une issue avec le label "enhancement"
2. Décrivez clairement la fonctionnalité et son utilité
3. Expliquez pourquoi cette fonctionnalité serait bénéfique
4. Proposez éventuellement une implémentation

### Soumettre une Pull Request 🔀

1. **Fork** le repository
2. **Clone** votre fork localement
3. **Créez une branche** depuis `develop` :
   ```bash
   git checkout -b feature/ma-nouvelle-fonctionnalite
   ```
4. **Faites vos modifications** en suivant nos conventions
5. **Testez** vos changements
6. **Commit** avec des messages clairs :
   ```bash
   git commit -m "feat: ajouter fonctionnalité X"
   ```
7. **Push** vers votre fork :
   ```bash
   git push origin feature/ma-nouvelle-fonctionnalite
   ```
8. **Ouvrez une Pull Request** vers `develop`

## 📝 Conventions de Code

### Messages de Commit

Nous utilisons les [Conventional Commits](https://www.conventionalcommits.org/) :

- `feat:` - Nouvelle fonctionnalité
- `fix:` - Correction de bug
- `docs:` - Documentation uniquement
- `style:` - Formatage, points-virgules, etc. (pas de changement de code)
- `refactor:` - Refactoring de code
- `perf:` - Amélioration des performances
- `test:` - Ajout ou modification de tests
- `chore:` - Mise à jour des tâches de build, configuration, etc.

Exemples :
```
feat: ajouter système de notifications push
fix: corriger calcul de stock réservé
docs: mettre à jour README avec instructions Docker
```

### Style de Code PHP

- Suivre [PSR-12](https://www.php-fig.org/psr/psr-12/)
- Utiliser les type hints
- Commenter le code complexe
- Noms de variables en camelCase
- Noms de classes en PascalCase

```php
// ✅ Bon
public function calculateTotal(Order $order): float
{
    return $order->items->sum('total');
}

// ❌ Mauvais
function calc($o) {
    return $o->items->sum('total');
}
```

### Style de Code JavaScript/Vue

- Suivre le [Vue Style Guide](https://vuejs.org/style-guide/)
- Utiliser ESLint
- Préférer `const` et `let` au lieu de `var`
- Noms de composants en PascalCase
- Props et événements en kebab-case dans les templates

```vue
<!-- ✅ Bon -->
<template>
  <ProductCard 
    :product="product" 
    @add-to-cart="handleAddToCart" 
  />
</template>

<script setup>
const props = defineProps({
  product: {
    type: Object,
    required: true
  }
});
</script>
```

## 🧪 Tests

### Exécuter les Tests

```bash
# Tests PHP
php artisan test

# Tests avec couverture
php artisan test --coverage

# Tests JavaScript
npm run test
```

### Écrire des Tests

- Tous les nouveaux features doivent inclure des tests
- Visez une couverture de code > 80%
- Testez les cas nominaux ET les cas d'erreur

Exemple de test Laravel :

```php
public function test_user_can_create_product()
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/api/v1/products', [
            'name' => 'Test Product',
            'price' => 99.99,
        ]);
    
    $response->assertStatus(201);
    $this->assertDatabaseHas('products', [
        'name' => 'Test Product'
    ]);
}
```

## 📚 Documentation

- Mettez à jour la documentation si vos changements affectent l'utilisation
- Ajoutez des commentaires PHPDoc pour les fonctions publiques
- Mettez à jour le README si nécessaire

## 🔍 Processus de Review

1. Au moins un reviewer doit approuver la PR
2. Tous les tests doivent passer
3. Le code doit respecter les conventions
4. La PR doit être à jour avec `develop`

## 🏷️ Labels

Nous utilisons ces labels pour organiser les issues :

- `bug` - Quelque chose ne fonctionne pas
- `enhancement` - Nouvelle fonctionnalité ou amélioration
- `documentation` - Améliorations de la documentation
- `good first issue` - Bon pour les nouveaux contributeurs
- `help wanted` - Besoin d'aide de la communauté
- `priority: high` - Priorité haute
- `priority: low` - Priorité basse

## 💬 Questions ?

N'hésitez pas à :
- Ouvrir une issue pour discuter
- Rejoindre nos discussions sur GitHub
- Contacter l'équipe à contribute@solotrade.com

## 🎁 Reconnaissance

Tous les contributeurs seront mentionnés dans notre fichier CONTRIBUTORS.md et dans les release notes !

---

**Merci de contribuer à SoloTrade ! 🚀**
