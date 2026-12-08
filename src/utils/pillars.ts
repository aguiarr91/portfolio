export type PillarTheme = 'profissional' | 'academico' | 'hobbies';
export type LayoutTheme = PillarTheme | 'neutro';

export interface SubNavItem {
  label: string;
  href: string;
}

export const PILLAR_SUBNAV: Record<PillarTheme, SubNavItem[]> = {
  profissional: [
    { label: 'Trajetória & Stack', href: '/cv/' },
    { label: 'Consultoria & Contato', href: '/cv/servicos/' }
  ],
  academico: [
    { label: 'Formação & Cursos', href: '/academico/' },
    { label: 'Pesquisa & Fichamentos', href: '/academico/pesquisa/' }
  ],
  hobbies: [
    { label: 'Visão Geral', href: '/hobbies/' },
    { label: 'Marmita Express', href: '/hobbies/marmita-express/' },
    { label: 'Trunfinho', href: '/hobbies/trunfinho/' },
    { label: 'Ficção', href: '/hobbies/ficcao/' },
    { label: 'Estante Cultural', href: '/hobbies/estante/' },
    { label: 'Setup & Ferramentas', href: '/hobbies/setup/' }
  ]
};

export interface PillarMeta {
  id: PillarTheme;
  label: string;
  shortLabel: string;
  href: string;
  accentLight: string;
  accentDark: string;
  accentSoft: string;
  summary: string;
}

export const PILLARS: Record<PillarTheme, PillarMeta> = {
  profissional: {
    id: 'profissional',
    label: 'Profissional',
    shortLabel: 'Profissional',
    href: '/cv/',
    accentLight: '#D97706',
    accentDark: '#F59E0B',
    accentSoft: '#FEF3C7',
    summary:
      'Pipelines ETL em Python/SQL, modelagem analítica, dashboards executivos e 5 anos de liderança técnica em BI.'
  },
  academico: {
    id: 'academico',
    label: 'Acadêmico',
    shortLabel: 'Acadêmico',
    href: '/academico/',
    accentLight: '#0D9488',
    accentDark: '#2DD4BF',
    accentSoft: '#CCFBF1',
    summary:
      'Conclusão em Gestão Empresarial (FATEC Tatuapé), estudos em arquitetura de informação, IA aplicada e metodologias de pesquisa.'
  },
  hobbies: {
    id: 'hobbies',
    label: 'Hobbies',
    shortLabel: 'Hobbies',
    href: '/hobbies/',
    accentLight: '#DB2777',
    accentDark: '#EC4899',
    accentSoft: '#FCE7F3',
    summary:
      'Desenvolvimento de jogos indie (Marmita Express), bots procedurais (Trunfinho), ficção especulativa urbana e colecionismo.'
  }
};

export function formatDatePtBR(date: Date): string {
  return new Intl.DateTimeFormat('pt-BR', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    timeZone: 'UTC'
  })
    .format(date)
    .replace('.', '');
}
