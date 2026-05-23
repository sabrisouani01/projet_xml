declare variable $categorie := "Intelligence Artificielle";

<membres>
{
  for $m in doc("club")//membre
  let $cat := doc("club")//categorie[@id=$m/@categorieRef]
  where $cat/@libelle = $categorie
  order by $m/nom, $m/prenom
  return
  <membre>
    <nom>{data($m/nom)}</nom>
    <prenom>{data($m/prenom)}</prenom>
  </membre>
}
</membres>