<?php
namespace App\Models;use Illuminate\Database\Eloquent\Attributes\Fillable;use Illuminate\Database\Eloquent\Attributes\Scope;use Illuminate\Database\Eloquent\Builder;use Illuminate\Database\Eloquent\Factories\HasFactory;use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['student_profile_id','title','summary','lessons','video_url','poster_url','status','reviewed_by','reviewed_at','published_at'])]
class StudentExperience extends Model{use HasFactory;protected function casts():array{return['reviewed_at'=>'datetime','published_at'=>'datetime'];}
public function studentProfile():BelongsTo{return $this->belongsTo(StudentProfile::class);}public function reviewer():BelongsTo{return $this->belongsTo(User::class,'reviewed_by');}
#[Scope]public function published(Builder $q):Builder{return $q->where('status','published')->whereNotNull('published_at');}
public function embedUrl():?string{if(!$this->video_url)return null;if(preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([\w-]+)~',$this->video_url,$m))return 'https://www.youtube-nocookie.com/embed/'.$m[1];if(preg_match('~vimeo\.com/(\d+)~',$this->video_url,$m))return 'https://player.vimeo.com/video/'.$m[1];return null;}
public function isDirectVideo():bool{return (bool)preg_match('/\.(mp4|webm)(\?.*)?$/i',(string)$this->video_url);}}
