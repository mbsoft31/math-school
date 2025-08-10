// ---------- Enums ----------
export type LessonType = 'video' | 'pdf' | 'markdown';
export type TriggerType = 'time' | 'section';
export type AttemptStatus = 'started' | 'completed' | 'skipped';

// ---------- Core Models ----------
export interface Course {
  id: number;
  title: string;
  description: string;
  author_id: number;
  published_at: string | null;       // ISO string
  created_at?: string;
  updated_at?: string;
  deleted_at?: string | null;
}

export interface Lesson {
  id: number;
  course_id: number;
  title: string;
  description: string | null;
  order: number;
  type: LessonType;
  content_url: string | null;
  body: string | null;
  created_at?: string;
  updated_at?: string;
  deleted_at?: string | null;
}

export interface Section {
  id: number;
  lesson_id: number;
  title: string;
  order: number;
  body: string;
  created_at?: string;
  updated_at?: string;
  deleted_at?: string | null;
}

export interface Question {
  id: number;
  title: string;
  body: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface Checkpoint {
  id: number;
  lesson_id: number;
  question_id: number | null;
  trigger_type: TriggerType | null;
  timecode_seconds: number | null;
  section_order: number | null;
  required: boolean;
  hint: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface CheckpointAttempt {
  id: number;
  checkpoint_id: number;
  user_id: number;
  status: AttemptStatus;
  score: number | null;            // decimal(5,2) on server
  started_at: string | null;       // ISO
  submitted_at: string | null;     // ISO
  created_at?: string;
  updated_at?: string;
}

export interface CheckpointAnswer {
  id: number;
  attempt_id: number;
  answer_text: string | null;
  answer_data: Record<string, unknown> | null;
  created_at?: string;
  updated_at?: string;
}

// ---------- Resource Shapes ----------
export interface CourseListItem extends Course {
  lessons_count?: number;
  lessons?: LessonSummary[];
}
export interface LessonSummary {
  id: number;
  course_id: number;
  title: string;
  description: string | null;
  order: number;
  type: LessonType;
  content_url?: string | null;
}
export interface Paginated<T> {
  data: T[];
  links: Record<string, string | null>;
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    path: string;
    [k: string]: unknown;
  };
}

export interface CourseDetail extends Course {
  author?: { id: number; name: string };
  lessons: LessonSummary[];
}

export interface LessonDetail extends Lesson {
  course?: { id: number; title: string };
  sections: Section[];
  checkpoints: Checkpoint[];
}

export type SectionDetail = Section;

export interface AttemptResource {
  id: number;
  checkpoint_id: number;
  user_id: number;
  status: AttemptStatus;
  score: number | null;
  started_at: string | null;
  submitted_at: string | null;
  answer?: {
    answer_text: string | null;
    answer_data: Record<string, unknown> | null;
  };
}
